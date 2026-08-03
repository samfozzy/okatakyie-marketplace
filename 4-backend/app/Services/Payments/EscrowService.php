<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\OrderEvent;
use Illuminate\Support\Facades\DB;

/**
 * The escrow engine. Order money lifecycle:
 *
 *  PAID       gateway -> escrow (full order total held)
 *  DELIVERED  starts the confirmation window (escrow_release_due_at = +72h)
 *  RELEASED   escrow -> vendor 80% + revenue 20% (product subtotal, Alibaba-style:
 *             commission never touches the delivery fee — that splits with the rider)
 *  DISPUTED   window frozen until admin arbitrates
 *  REFUNDED   escrow -> gateway (money returned via Hubtel refund/transfer)
 */
class EscrowService
{
    public function __construct(private LedgerService $ledger) {}

    /** Called once the Hubtel callback is verified. */
    public function hold(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $this->ledger->post([
                ['account' => 'gateway', 'holder_id' => null, 'direction' => 'debit',  'amount' => $order->total_pesewas],
                ['account' => 'escrow',  'holder_id' => null, 'direction' => 'credit', 'amount' => $order->total_pesewas],
            ], 'order', $order->id, "Escrow hold for {$order->number}");

            $order->update(['status' => 'paid', 'paid_at' => now()]);
            $this->event($order, 'escrow.held', ['amount' => $order->total_pesewas]);
        });
    }

    /** Rider OTP handover / courier confirms delivery: start the 3-day countdown. */
    public function markDelivered(Order $order): void
    {
        $order->update([
            'status'                 => 'delivered',
            'delivered_at'           => now(),
            'escrow_release_due_at'  => now()->addHours(config('marketplace.escrow_hours')),
        ]);
        $this->event($order, 'delivered', ['auto_release_at' => $order->escrow_release_due_at]);
    }

    /** Customer taps Confirm Receipt, or the scheduler fires at +72h. */
    public function release(Order $order, bool $auto = false): void
    {
        DB::transaction(function () use ($order, $auto) {
            // Lock the row: confirm-receipt and the scheduler must never double-release.
            $order = Order::lockForUpdate()->find($order->id);

            if ($order->status !== 'delivered') {
                return; // already released, disputed, or refunded
            }

            $commissionBps = $order->vendorProfile->commission_bps
                ?? $this->currentPlatformRate();

            $commission = intdiv($order->subtotal_pesewas * $commissionBps, 10000);
            $vendorCut  = $order->subtotal_pesewas - $commission;

            $legs = [
                ['account' => 'escrow',  'holder_id' => null,                            'direction' => 'debit',  'amount' => $order->subtotal_pesewas],
                ['account' => 'vendor',  'holder_id' => $order->vendor_profile_id,       'direction' => 'credit', 'amount' => $vendorCut],
                ['account' => 'revenue', 'holder_id' => null,                            'direction' => 'credit', 'amount' => $commission],
            ];

            $this->ledger->post($legs, 'order', $order->id,
                sprintf('%s release %s: vendor %d + platform %d',
                    $auto ? 'Auto' : 'Buyer-confirmed', $order->number, $vendorCut, $commission));

            $order->update(['status' => 'released', 'released_at' => now()]);
            $this->ledger->syncWallet('vendor', $order->vendor_profile_id);

            // Float-minimization mode: pay the vendor out immediately (see config note).
            if (config('marketplace.auto_payout_on_release')) {
                rescue(fn () => app(\App\Services\Payments\PayoutService::class)
                    ->requestWithdrawal('vendor', $order->vendor_profile_id, $vendorCut));
            }
            $this->event($order, $auto ? 'escrow.auto_released' : 'escrow.released',
                ['vendor' => $vendorCut, 'platform' => $commission]);
            // OrderReleased event -> vendor notification + email fire from a listener.
        });
    }

    /**
     * Launch economics: 10% commission until the platform completes 500 released
     * purchases, then the standard 20% applies automatically. Cached for 10 minutes
     * so the count query doesn't run on every release; the transition is seamless.
     */
    private function currentPlatformRate(): int
    {
        $released = \Illuminate\Support\Facades\Cache::remember('platform.released_count',
            now()->addMinutes(10),
            fn () => Order::where('status', 'released')->whereNotNull('parent_id')->count());

        return $released < config('marketplace.intro_purchase_threshold')
            ? config('marketplace.commission_bps_intro')   // 10% introductory
            : config('marketplace.commission_bps');        // 20% standard
    }

    /** Rider's cut settles immediately on OTP-confirmed delivery (separate from product escrow). */
    public function settleDeliveryFee(Order $order, int $riderProfileId): void
    {
        if ($order->delivery_pesewas === 0) {
            return;
        }

        $platformBps = config('marketplace.delivery_platform_bps');
        $platformCut = intdiv($order->delivery_pesewas * $platformBps, 10000);
        $riderCut    = $order->delivery_pesewas - $platformCut;

        $this->ledger->post([
            ['account' => 'escrow',  'holder_id' => null,            'direction' => 'debit',  'amount' => $order->delivery_pesewas],
            ['account' => 'rider',   'holder_id' => $riderProfileId, 'direction' => 'credit', 'amount' => $riderCut],
            ['account' => 'revenue', 'holder_id' => null,            'direction' => 'credit', 'amount' => $platformCut],
        ], 'order', $order->id, "Delivery fee split for {$order->number}");

        $this->ledger->syncWallet('rider', $riderProfileId);
    }

    /** Dispute opened before release: freeze the countdown, alert admin. */
    public function freeze(Order $order): void
    {
        $order->update(['status' => 'disputed', 'escrow_release_due_at' => null]);
        $this->event($order, 'escrow.frozen');
    }

    private function event(Order $order, string $event, array $meta = []): void
    {
        OrderEvent::create([
            'order_id'   => $order->id,
            'event'      => $event,
            'meta'       => $meta,
            'created_at' => now(),
        ]);
    }
}
