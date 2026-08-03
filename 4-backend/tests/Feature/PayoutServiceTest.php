<?php

namespace Tests\Feature;

use App\Models\Payout;
use App\Models\User;
use App\Models\VendorProfile;
use App\Services\Hubtel\HubtelClient;
use App\Services\Payments\LedgerService;
use App\Services\Payments\PayoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Tests\TestCase;

class PayoutServiceTest extends TestCase
{
    use RefreshDatabase;

    private function vendorWithBalance(int $pesewas): VendorProfile
    {
        $user = User::create(['name' => 'Kofi', 'email' => Str::random(8).'@t.gh', 'password' => 'secret123', 'role' => 'vendor', 'phone' => '0244000000']);
        $vendor = VendorProfile::create(['user_id' => $user->id, 'shop_name' => Str::random(10), 'slug' => Str::random(10), 'status' => 'approved']);

        app(LedgerService::class)->post([
            ['account' => 'escrow', 'holder_id' => null,       'direction' => 'debit',  'amount' => $pesewas],
            ['account' => 'vendor', 'holder_id' => $vendor->id, 'direction' => 'credit', 'amount' => $pesewas],
        ], 'order', 1);

        return $vendor;
    }

    public function test_withdrawal_over_balance_is_rejected(): void
    {
        $vendor = $this->vendorWithBalance(5000); // GH₵50

        $this->expectException(InvalidArgumentException::class);
        app(PayoutService::class)->requestWithdrawal('vendor', $vendor->id, 6000);
    }

    public function test_withdrawal_debits_wallet_immediately_preventing_double_spend(): void
    {
        $vendor = $this->vendorWithBalance(10000);
        $payouts = app(PayoutService::class);

        $payouts->requestWithdrawal('vendor', $vendor->id, 8000);

        // Balance already reduced — a second GH₵80 request must fail even before Hubtel runs.
        $this->expectException(InvalidArgumentException::class);
        $payouts->requestWithdrawal('vendor', $vendor->id, 8000);
    }

    public function test_failed_hubtel_transfer_reverses_the_hold(): void
    {
        $vendor = $this->vendorWithBalance(10000);

        $this->mock(HubtelClient::class, fn ($mock) =>
            $mock->shouldReceive('sendMoney')->andThrow(new \RuntimeException('Hubtel down')));

        $payout = app(PayoutService::class)->requestWithdrawal('vendor', $vendor->id, 8000);
        app(PayoutService::class)->execute($payout);

        $this->assertEquals('failed', $payout->fresh()->status);
        // Money is back: full GH₵100 available again.
        $wallet = app(LedgerService::class)->syncWallet('vendor', $vendor->id);
        $this->assertEquals(10000, $wallet->available_pesewas);
    }

    public function test_large_payouts_queue_for_four_eyes_approval(): void
    {
        $vendor = $this->vendorWithBalance(600000); // GH₵6,000 > threshold

        $payout = app(PayoutService::class)->requestWithdrawal('vendor', $vendor->id, 600000);

        $this->assertEquals('queued', $payout->status); // awaits second approval, not auto-processing
    }
}
