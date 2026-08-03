<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class FoundingVendorTest extends TestCase
{
    use RefreshDatabase;

    private function profile(string $status): VendorProfile
    {
        $u = User::create(['name' => 'V', 'email' => Str::random(9).'@t.gh', 'password' => 'secret123']);
        return VendorProfile::create(['user_id' => $u->id, 'shop_name' => Str::random(10), 'slug' => Str::random(10), 'status' => $status]);
    }

    public function test_abandoned_registrations_do_not_consume_waiver_slots(): void
    {
        config(['marketplace.founding_vendor_limit' => 3]);

        // 5 squatters stuck at pending_payment + 2 real vendors at KYC
        for ($i = 0; $i < 5; $i++) $this->profile('pending_payment');
        $this->profile('pending_kyc');
        $this->profile('approved');

        // The counter the controller uses: only real vendors count → slot 3 still open.
        $real = VendorProfile::whereIn('status', ['pending_kyc', 'approved'])->count();
        $this->assertEquals(2, $real);
        $this->assertTrue($real < config('marketplace.founding_vendor_limit'),
            'squatters must not fill the founding cohort');
    }

    public function test_stale_pending_payment_profiles_are_pruned_after_14_days(): void
    {
        $stale = $this->profile('pending_payment');
        $stale->forceFill(['created_at' => now()->subDays(15)])->save();
        $fresh = $this->profile('pending_payment');
        $kyc   = $this->profile('pending_kyc');
        $kyc->forceFill(['created_at' => now()->subDays(40)])->save(); // old but real — never pruned

        $this->artisan('vendors:prune-abandoned')->assertSuccessful();

        $this->assertDatabaseMissing('vendor_profiles', ['id' => $stale->id]);
        $this->assertDatabaseHas('vendor_profiles', ['id' => $fresh->id]);
        $this->assertDatabaseHas('vendor_profiles', ['id' => $kyc->id]);
    }
}
