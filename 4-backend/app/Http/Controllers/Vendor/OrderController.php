<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Services\Delivery\DispatchService;
use App\Services\Delivery\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('vendor_profile_id', $request->user()->vendorProfile->id)
            ->whereNotNull('parent_id')          // sub-orders only
            ->with(['items', 'delivery'])
            ->latest()->paginate(20);

        return view('vendor.orders.index', compact('orders'));
    }

    /** "Request Pickup" — creates the delivery job and pushes it to nearby riders. */
    public function requestPickup(Request $request, Order $order, PricingService $pricing, DispatchService $dispatch)
    {
        $profile = $request->user()->vendorProfile;
        abort_unless($order->vendor_profile_id === $profile->id, 403);
        abort_unless($order->status === 'paid', 400, 'Order is not ready for pickup.');

        $request->validate(['vehicle_type' => 'required|in:motorbike,pickup,truck']);

        $address = $order->parent?->address ?? $order->address;

        $delivery = Delivery::create([
            'number'        => 'DLV-' . strtoupper(Str::random(6)),
            'order_id'      => $order->id,
            'customer_id'   => $order->user_id,
            'vehicle_type'  => $request->vehicle_type,
            'pickup_lat'    => $profile->latitude,
            'pickup_lng'    => $profile->longitude,
            'pickup_text'   => $profile->shop_name . ', ' . $profile->region,
            'dropoff_lat'   => $address->latitude,
            'dropoff_lng'   => $address->longitude,
            'dropoff_text'  => $address->line1 . ', ' . $address->city,
            'fee_pesewas'   => $order->delivery_pesewas,
            'otp'           => str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT),
            'status'        => 'searching',
        ]);

        $order->update(['status' => 'packing']);

        // Push the job to candidate riders (broadcast/notification listeners consume this).
        $dispatch->candidates($delivery);
        // event(new DeliveryJobOffered($delivery, $riders));

        return back()->with('status', "Pickup requested — {$delivery->number}. Nearby riders alerted.");
    }
}
