<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\Hubtel\HubtelClient;
use App\Services\Payments\LedgerService;
use App\Models\Wallet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * The 06:00 reconciliation the Admin dashboard reports on:
 *  1. Sweep payments stuck 'pending' > 10 min — MoMo prompts arrive late; re-verify each.
 *  2. Re-verify yesterday's 'paid' payments against Hubtel — any mismatch is flagged loudly.
 *  3. Rebuild every wallet balance from the ledger (the ledger is truth; caches drift never).
 */
class ReconcileHubtel extends Command
{
    protected $signature = 'finance:reconcile';
    protected $description = 'Sweep pending payments, verify paid ones, resync wallets from the ledger';

    public function handle(HubtelClient $hubtel, LedgerService $ledger): int
    {
        $mismatches = 0;

        Payment::where('status', 'pending')->where('created_at', '<=', now()->subMinutes(10))
            ->each(function (Payment $payment) use ($hubtel) {
                $ref = $payment->order?->uuid ?? $payment->hubtel_checkout_id;
                $status = rescue(fn () => $hubtel->transactionStatus($ref), []);
                if (strcasecmp($status['status'] ?? '', 'Paid') === 0) {
                    // Route through the same verified path the webhook uses.
                    app(\App\Http\Controllers\HubtelCallbackController::class)(
                        request()->merge(['Data' => ['ClientReference' => $ref]]),
                        $hubtel, app(\App\Services\Payments\EscrowService::class));
                } elseif (in_array(strcasecmp($status['status'] ?? '', 'Failed') === 0, [true])) {
                    $payment->update(['status' => 'failed']);
                }
            });

        Payment::where('status', 'paid')->whereDate('paid_at', now()->subDay())
            ->each(function (Payment $payment) use ($hubtel, &$mismatches) {
                $ref = $payment->order?->uuid ?? $payment->hubtel_checkout_id;
                $status = rescue(fn () => $hubtel->transactionStatus($ref), null);
                if ($status && strcasecmp($status['status'] ?? '', 'Paid') !== 0) {
                    $mismatches++;
                    Log::critical("RECONCILIATION MISMATCH: payment #{$payment->id} ({$ref}) not Paid at Hubtel", $status);
                }
            });

        Wallet::query()->each(fn (Wallet $w) => $ledger->syncWallet($w->owner_type, $w->owner_id));

        $this->info("Reconciliation complete — {$mismatches} mismatch(es).");
        // Mismatch > 0 -> alert email to finance role (listener).

        return $mismatches === 0 ? self::SUCCESS : self::FAILURE;
    }
}
