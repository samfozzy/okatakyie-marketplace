<?php

namespace App\Services\Commerce;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Address;
use App\Services\Delivery\PricingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Builds the order tree from a multi-vendor cart:
 * one parent order (what the customer pays) + one sub-order per vendor
 * (what escrow settles). Delivery is quoted per vendor from their GPS pin
 * to the customer's pin — itemized separately, never inside the product price
 * unless the vendor's "price includes delivery" toggle is on.
 */
class CheckoutService
{
    public function __construct(private PricingService $pricing) {}

    public function build(Cart $cart, Address $address, array $deliveryChoices, ?string $couponCode = null): Order
    {
        $items = $cart->items()->with(['product.vendorProfile', 'variant'])->get();

        if ($items->isEmpty()) {
            throw new InvalidArgumentException('Cart is empty.');
        }

        return DB::transaction(function () use ($cart, $items, $address, $deliveryChoices, $couponCode) {
            $byVendor = $items->groupBy(fn ($i) => $i->product->vendor_profile_id);

            $parent = Order::create([
                'uuid'    => (string) Str::uuid(),
                'number'  => $this->nextNumber(),
                'user_id' => $cart->user_id,
                'address_id' => $address->id,
                'status'  => 'pending_payment',
            ]);

            $subtotal = 0; $delivery = 0;

            foreach ($byVendor as $vendorId => $vendorItems) {
                $sub = Order::create([
                    'uuid'      => (string) Str::uuid(),
                    'number'    => $this->nextNumber(),
                    'parent_id' => $parent->id,
                    'user_id'   => $cart->user_id,
                    'vendor_profile_id' => $vendorId,
                    'address_id'=> $address->id,
                    'status'    => 'pending_payment',
                ]);

                $subSubtotal = 0;
                $allInclusive = true;

                foreach ($vendorItems as $item) {
                    // Server-side stock + price snapshot: the client never sets a price.
                    $product = $item->product;
                    if ($product->status !== 'active' || $product->stock < $item->qty) {
                        throw new InvalidArgumentException("{$product->name} is out of stock.");
                    }

                    $unit = $product->price_pesewas + ($item->variant->price_delta_pesewas ?? 0);
                    $line = $unit * $item->qty;
                    $subSubtotal += $line;
                    $allInclusive = $allInclusive && $product->price_includes_delivery;

                    $sub->items()->create([
                        'product_id' => $product->id,
                        'product_variant_id' => $item->product_variant_id,
                        'name' => $product->name . ($item->variant ? " — {$item->variant->name}" : ''),
                        'unit_pesewas' => $unit,
                        'qty' => $item->qty,
                        'line_total_pesewas' => $line,
                    ]);

                    $product->decrement('stock', $item->qty);
                }

                // Per-vendor delivery quote: vendor pin -> customer pin, chosen vehicle.
                $choice = $deliveryChoices[$vendorId]
                    ?? throw new InvalidArgumentException('Missing delivery choice for a vendor.');

                $subDelivery = $allInclusive ? 0 : $this->pricing->quote(
                    $choice['vehicle_type'],
                    (float) $choice['road_km'],           // from Distance Matrix, server-fetched
                    $choice['package_size'] ?? 'small',
                );

                $sub->update([
                    'subtotal_pesewas' => $subSubtotal,
                    'delivery_pesewas' => $subDelivery,
                    'total_pesewas'    => $subSubtotal + $subDelivery,
                ]);

                $subtotal += $subSubtotal;
                $delivery += $subDelivery;
            }

            $discount = $couponCode ? $this->applyCoupon($couponCode, $subtotal) : 0;

            $parent->update([
                'subtotal_pesewas' => $subtotal,
                'delivery_pesewas' => $delivery,
                'discount_pesewas' => $discount,
                'total_pesewas'    => $subtotal + $delivery - $discount,
            ]);

            $cart->items()->delete();

            return $parent;
        });
    }

    private function applyCoupon(string $code, int $subtotal): int
    {
        $coupon = Coupon::where('code', strtoupper($code))->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->lockForUpdate()->first();

        if (! $coupon || $subtotal < $coupon->min_order_pesewas
            || ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses)) {
            return 0;
        }

        $coupon->increment('used_count');

        return min($subtotal, $coupon->type === 'percent'
            ? intdiv($subtotal * $coupon->value, 100)
            : (int) $coupon->value);
    }

    private function nextNumber(): string
    {
        return 'OKT-' . str_pad((string) ((Order::max('id') ?? 0) + 20000), 5, '0', STR_PAD_LEFT);
    }
}
