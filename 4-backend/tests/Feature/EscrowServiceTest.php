<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\LedgerEntry;
use App\Services\Payments\EscrowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class EscrowServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(int $subtotal = 50000, int $delivery = 2500): Order
    {
        $customer = User::create(['name' => 'Ama', 'email' => Str::random(8).'@t.gh', 'password' => 'secret123', 'role' => 'customer']);
        $vendorUser = User::create(['name' => 'Kofi', 'email' => Str::random(8).'@t.gh', 'password' => 'secret123', 'role' => 'vendor']);
        $vendor = VendorProfile::create(['user_id' => $vendorUser->id, 'shop_name' => Str::random(10), 'slug' => Str::random(10), 'status' => 'approved']);

        $parent = Order::create(['uuid' => Str::uuid(), 'number' => 'OKT-'.rand(10000,99999), 'user_id' => $customer->id, 'status' => 'pending_payment', 'total_pesewas' => $subtotal + $delivery]);

        return Order::create([
            'uuid' => Str::uuid(), 'number' => 'OKT-'.rand(10000,99999), 'parent_id' => $parent->id,
            'user_id' => $customer->id, 'vendor_profile_id' => $vendor->id, 'status' => 'delivered',
            'subtotal_pesewas' => $subtotal, 'delivery_pesewas' => $delivery,
            'total_pesewas' => $subtotal + $delivery,
            'delivered_at' => now(), 'escrow_release_due_at' => now()->addHours(72),
        ]);
    }

    public function test_release_splits_at_intro_rate_below_threshold(): void
    {
        config(['marketplace.commission_bps_intro' => 1000, 'marketplace.intro_purchase_threshold' => 500]);
        $order = $this->makeOrder(subtotal: 50000); // GH₵500

        app(EscrowService::class)->release($order);

        // Intro 10%: vendor 45000, platform 5000 — commission on subtotal only.
        $this->assertEquals(45000, LedgerEntry::where('account', 'vendor')->where('direction', 'credit')->sum('amount_pesewas'));
        $this->assertEquals(5000,  LedgerEntry::where('account', 'revenue')->where('direction', 'credit')->sum('amount_pesewas'));
        $this->assertEquals('released', $order->fresh()->status);
    }

    public function test_release_uses_standard_rate_after_threshold(): void
    {
        config(['marketplace.intro_purchase_threshold' => 0, 'marketplace.commission_bps' => 2000]);
        \Illuminate\Support\Facades\Cache::forget('platform.released_count');
        $order = $this->makeOrder(subtotal: 50000);

        app(EscrowService::class)->release($order);

        $this->assertEquals(40000, LedgerEntry::where('account', 'vendor')->where('direction', 'credit')->sum('amount_pesewas'));
        $this->assertEquals(10000, LedgerEntry::where('account', 'revenue')->where('direction', 'credit')->sum('amount_pesewas'));
    }

    public function test_double_release_is_idempotent(): void
    {
        config(['marketplace.intro_purchase_threshold' => 0]);
        $order = $this->makeOrder();
        $escrow = app(EscrowService::class);

        $escrow->release($order);          // buyer taps Confirm Receipt
        $escrow->release($order->fresh(), auto: true); // cron fires a second later

        // The vendor was credited exactly once.
        $this->assertEquals(1, LedgerEntry::where('account', 'vendor')->where('direction', 'credit')->count());
    }

    public function test_frozen_dispute_blocks_release(): void
    {
        $order = $this->makeOrder();
        $escrow = app(EscrowService::class);

        $escrow->freeze($order);
        $escrow->release($order->fresh(), auto: true); // auto-release must NOT fire on a dispute

        $this->assertEquals('disputed', $order->fresh()->status);
        $this->assertEquals(0, LedgerEntry::where('account', 'vendor')->count());
    }

    public function test_delivery_fee_splits_80_20_with_rider(): void
    {
        $order = $this->makeOrder(delivery: 2000); // GH₵20 fee
        $riderUser = User::create(['name' => 'Kwame', 'email' => Str::random(8).'@t.gh', 'password' => 'secret123', 'role' => 'rider']);
        $rider = \App\Models\RiderProfile::create(['user_id' => $riderUser->id, 'vehicle_type' => 'motorbike',
            'vehicle_registration' => 'GR-1', 'license_path' => 'x', 'ghana_card_path' => 'x', 'momo_number' => '024', 'status' => 'approved']);

        app(EscrowService::class)->settleDeliveryFee($order, $rider->id);

        $this->assertEquals(1600, LedgerEntry::where('account', 'rider')->where('direction', 'credit')->sum('amount_pesewas'));
        $this->assertEquals(400,  LedgerEntry::where('account', 'revenue')->where('direction', 'credit')->sum('amount_pesewas'));
    }
}
