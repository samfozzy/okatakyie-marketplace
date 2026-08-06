<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Commerce\CheckoutService;
use App\Services\Delivery\DistanceService;
use App\Services\Delivery\PricingService;
use App\Services\Hubtel\HubtelClient;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Show the checkout page: saved addresses to choose from, and a live
     * per-vendor delivery quote for each vehicle option, so the customer
     * sees the real total before placing the order.
     */
    public function show(Request $request, DistanceService $distance, PricingService $pricing)
    {
        $cart = $this->currentCart($request);
        $items = $cart->items()->with(['product.vendorProfile', 'variant'])->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $byVendor = $items->groupBy(fn ($i) => $i->product->vendor_profile_id);
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->get();
        $defaultAddress = $addresses->first();

        // Live delivery quotes per vendor, per eligible vehicle, so the customer
        // can pick one on this page rather than guessing what it will cost.
        $vendorQuotes = [];
        foreach ($byVendor as $vendorId => $vendorItems) {
            $vendor = $vendorItems->first()->product->vendorProfile;
            $packageSize = 'small'; // Product doesn't carry a size field yet; see note in DEPLOYMENT.md
            $vehicles = $pricing->vehiclesFor($packageSize);

            $roadKm = ($defaultAddress && $vendor->latitude && $vendor->longitude)
                ? $distance->roadKm($vendor->latitude, $vendor->longitude, $defaultAddress->latitude, $defaultAddress->longitude)
                : null;

            $options = [];
            foreach ($vehicles as $vehicle) {
                $options[$vehicle] = $roadKm !== null ? $pricing->quote($vehicle, $roadKm, $packageSize) : null;
            }

            $vendorQuotes[$vendorId] = [
                'vendor'   => $vendor,
                'items'    => $vendorItems,
                'road_km'  => $roadKm,
                'options'  => $options,
            ];
        }

        return view('checkout.show', [
            'addresses'    => $addresses,
            'vendorQuotes' => $vendorQuotes,
            'subtotal_pesewas' => $items->sum(fn ($i) => ($i->product->price_pesewas + ($i->variant->price_delta_pesewas ?? 0)) * $i->qty),
        ]);
    }

    /**
     * Build the order from the cart (CheckoutService), then hand off to
     * Hubtel exactly as pay() below already does for an existing order.
     */
    public function store(Request $request, CheckoutService $checkout)
    {
        $data = $request->validate([
            'address_id' => ['required', 'exists:addresses,id'],
            'vehicle'    => ['required', 'array'],
            'vehicle.*'  => ['required', 'string'],
            'coupon_code' => ['nullable', 'string'],
        ]);

        $address = Address::where('id', $data['address_id'])->where('user_id', $request->user()->id)->firstOrFail();
        $cart = $this->currentCart($request);
        $items = $cart->items()->with('product')->get();
        $byVendor = $items->groupBy(fn ($i) => $i->product->vendor_profile_id);

        $deliveryChoices = [];
        foreach ($byVendor as $vendorId => $vendorItems) {
            $vendor = $vendorItems->first()->product->vendorProfile;
            $roadKm = ($vendor->latitude && $vendor->longitude && $address->latitude && $address->longitude)
                ? app(DistanceService::class)->roadKm($vendor->latitude, $vendor->longitude, $address->latitude, $address->longitude)
                : 0.0;

            $deliveryChoices[$vendorId] = [
                'vehicle_type' => $data['vehicle'][$vendorId] ?? 'motorbike',
                'road_km'      => $roadKm,
                'package_size' => 'small',
            ];
        }

        try {
            $order = $checkout->build($cart, $address, $deliveryChoices, $data['coupon_code'] ?? null);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['cart' => $e->getMessage()]);
        }

        // Not a redirect to checkout.pay (that route is POST-only; a redirect is
        // always GET) - initiate payment directly on the order we just built.
        return $this->initiatePayment($order, $request->user(), app(HubtelClient::class));
    }

    /**
     * Build the order tree (parent + one sub-order per vendor), then hand off to Hubtel.
     * The customer pays ONE total; the ledger splits it later per sub-order.
     */
    public function pay(Request $request, HubtelClient $hubtel)
    {
        $order = Order::where('uuid', $request->route('uuid'))
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending_payment')
            ->firstOrFail();

        return $this->initiatePayment($order, $request->user(), $hubtel);
    }

    private function initiatePayment(Order $order, $user, HubtelClient $hubtel)
    {
        $payment = Payment::create([
            'order_id'       => $order->id,
            'user_id'        => $user->id,
            'purpose'        => 'order',
            'amount_pesewas' => $order->total_pesewas,
            'status'         => 'initiated',
        ]);

        $checkoutSession = $hubtel->createCheckout(
            clientReference: $order->uuid,
            amountPesewas:   $order->total_pesewas,
            description:     "Okatakyie order {$order->number}",
        );

        $payment->update(['hubtel_checkout_id' => $checkoutSession['checkoutId'], 'status' => 'pending']);

        return redirect()->away($checkoutSession['checkoutUrl']);
    }

    private function currentCart(Request $request): Cart
    {
        if ($request->user()) {
            return Cart::firstOrCreate(['user_id' => $request->user()->id]);
        }

        $token = $request->session()->get('cart_session_token');

        return $token
            ? Cart::firstOrCreate(['session_token' => $token])
            : Cart::create(['session_token' => (string) \Illuminate\Support\Str::uuid()]);
    }

    /**
     * Hubtel's return_url is a fixed URL (see config/hubtel.php) - it does not
     * carry the order reference back. The webhook (HubtelCallbackController) is
     * the authoritative status update and may land slightly after the browser
     * redirect, so this shows the user's most recent order and its current
     * status, whatever that is at the moment they land here.
     */
    public function return(Request $request)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->whereNull('parent_id')
            ->latest()
            ->first();

        return view('checkout.return', ['order' => $order]);
    }
}
