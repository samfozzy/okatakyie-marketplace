<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Services\Delivery\DistanceService;
use App\Services\Delivery\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Standalone "send anything" courier booking - not tied to a marketplace
 * order (Delivery::order_id stays null here), matching how the rider job
 * feed already distinguishes 'marketplace' vs 'courier' jobs by that same
 * nullability (see RiderController::jobFeed()).
 */
class CourierController extends Controller
{
    public function show()
    {
        return view('courier.book');
    }

    /** Live quotes for every vehicle eligible for the chosen package size. */
    public function quote(Request $request, DistanceService $distance, PricingService $pricing)
    {
        $data = $request->validate([
            'pickup_lat'   => 'required|numeric|between:-90,90',
            'pickup_lng'   => 'required|numeric|between:-180,180',
            'dropoff_lat'  => 'required|numeric|between:-90,90',
            'dropoff_lng'  => 'required|numeric|between:-180,180',
            'package_size' => 'required|in:envelope,small,large,bulky',
        ]);

        $roadKm = $distance->roadKm($data['pickup_lat'], $data['pickup_lng'], $data['dropoff_lat'], $data['dropoff_lng']);

        $options = collect($pricing->vehiclesFor($data['package_size']))->map(fn ($vehicle) => [
            'vehicle_type' => $vehicle,
            'fee_pesewas'  => $pricing->quote($vehicle, $roadKm, $data['package_size']),
        ]);

        return response()->json(['road_km' => $roadKm, 'options' => $options]);
    }

    public function store(Request $request, DistanceService $distance, PricingService $pricing)
    {
        $data = $request->validate([
            'vehicle_type'  => 'required|in:motorbike,pickup,truck',
            'package_size'  => 'required|in:envelope,small,large,bulky',
            'pickup_lat'    => 'required|numeric|between:-90,90',
            'pickup_lng'    => 'required|numeric|between:-180,180',
            'pickup_text'   => 'required|string|max:255',
            'dropoff_lat'   => 'required|numeric|between:-90,90',
            'dropoff_lng'   => 'required|numeric|between:-180,180',
            'dropoff_text'  => 'required|string|max:255',
        ]);

        if (! in_array($data['vehicle_type'], $pricing->vehiclesFor($data['package_size']), true)) {
            return back()->withErrors(['vehicle_type' => ucfirst($data['package_size']) . ' items need a larger vehicle.']);
        }

        // Never trust a client-submitted fee (the quote() endpoint is for display
        // only) - recompute road_km and the fee server-side, same principle
        // CheckoutService already applies to marketplace orders.
        $roadKm = $distance->roadKm($data['pickup_lat'], $data['pickup_lng'], $data['dropoff_lat'], $data['dropoff_lng']);
        $fee = $pricing->quote($data['vehicle_type'], $roadKm, $data['package_size']);

        $delivery = Delivery::create([
            ...$data,
            'road_km'     => $roadKm,
            'fee_pesewas' => $fee,
            'number'      => 'DLV-' . strtoupper(Str::random(6)),
            'customer_id' => $request->user()->id,
            'otp'         => str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT),
            'status'      => 'searching',
        ]);

        return redirect()->route('courier.book')
            ->with('status', "Courier booked — #{$delivery->number}. We're finding a nearby rider now; the receiver's handover code was sent by SMS.");
    }
}
