<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * IDOR (Insecure Direct Object Reference) — the most common real-world marketplace
 * breach, found by simply incrementing an ID in a URL. Every one of these asserts
 * that user A CANNOT read or act on user B's object. If any of these ever go green
 * without the guard, someone can read another person's escrow, chat, or documents.
 */
class AuthorizationIdorTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::create(['name' => Str::random(6), 'email' => Str::random(8).'@t.gh',
            'password' => 'secret123', 'role' => 'customer', 'phone' => '02'.rand(10000000, 99999999)]);
    }

    private function orderFor(User $owner): Order
    {
        return Order::create(['uuid' => Str::uuid(), 'number' => 'OKT-'.rand(10000, 99999),
            'user_id' => $owner->id, 'parent_id' => 1, 'status' => 'delivered',
            'total_pesewas' => 50000, 'subtotal_pesewas' => 50000]);
    }

    public function test_a_user_cannot_view_another_users_order_tracking(): void
    {
        $ama = $this->customer();
        $kofi = $this->customer();
        $amasOrder = $this->orderFor($ama);

        $this->actingAs($kofi)
            ->get("/account/orders/{$amasOrder->number}")
            ->assertForbidden(); // 403, not 200 — Kofi must never see Ama's order
    }

    public function test_a_user_cannot_confirm_receipt_on_another_users_order(): void
    {
        $ama = $this->customer();
        $kofi = $this->customer();
        $amasOrder = $this->orderFor($ama);

        // Confirming release money — the highest-value IDOR target.
        $this->actingAs($kofi)
            ->post("/account/orders/{$amasOrder->number}/confirm")
            ->assertForbidden();

        $this->assertEquals('delivered', $amasOrder->fresh()->status); // unchanged
    }

    public function test_a_user_cannot_open_a_dispute_on_another_users_order(): void
    {
        $ama = $this->customer();
        $kofi = $this->customer();
        $amasOrder = $this->orderFor($ama);

        $this->actingAs($kofi)
            ->post("/account/orders/{$amasOrder->number}/dispute", ['reason' => 'fishing'])
            ->assertForbidden();
    }

    public function test_a_user_cannot_read_courier_location_of_another_users_order(): void
    {
        $ama = $this->customer();
        $kofi = $this->customer();
        $amasOrder = $this->orderFor($ama);

        $this->actingAs($kofi)
            ->getJson("/orders/{$amasOrder->number}/courier-location")
            ->assertForbidden();
    }

    public function test_a_customer_cannot_reach_admin_routes_at_all(): void
    {
        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
        $this->actingAs($this->customer())->get('/admin/chats')->assertForbidden();
        $this->actingAs($this->customer())->get('/admin/escrow-desk')->assertForbidden();
    }

    public function test_a_vendor_cannot_read_another_vendors_earnings(): void
    {
        $u1 = User::create(['name' => 'V1', 'email' => Str::random(8).'@t.gh', 'password' => 'secret123', 'role' => 'vendor']);
        $u2 = User::create(['name' => 'V2', 'email' => Str::random(8).'@t.gh', 'password' => 'secret123', 'role' => 'vendor']);
        VendorProfile::create(['user_id' => $u1->id, 'shop_name' => 'A', 'slug' => Str::random(8), 'status' => 'approved']);
        $v2 = VendorProfile::create(['user_id' => $u2->id, 'shop_name' => 'B', 'slug' => Str::random(8), 'status' => 'approved']);

        // v1 tries to load v2's shop earnings by id
        $this->actingAs($u1)->get("/vendor/earnings?profile={$v2->id}")->assertForbidden();
    }

    public function test_unauthenticated_users_are_bounced_from_all_private_routes(): void
    {
        $this->get('/account/orders/OKT-00001')->assertRedirect('/login');
        $this->get('/vendor/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }
}
