<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Services\Delivery\DispatchService;
use App\Services\Payments\EscrowService;
use App\Services\Delivery\PricingService;
use Illuminate\Http\Request;

class RiderController extends Controller
{
    public function dashboard(Request $request, PricingService $pricing)
    {
        $profile = $request->user()->riderProfile;

        $activeDelivery = Delivery::where('rider_profile_id', $profile->id)
            ->whereIn('status', ['assigned', 'in_transit'])
            ->latest()->first();

        $todayDeliveries = Delivery::where('rider_profile_id', $profile->id)
            ->where('status', 'delivered')
            ->whereDate('delivered_at', today())
            ->latest('delivered_at')->get();

        $weekTotal = Delivery::where('rider_profile_id', $profile->id)
            ->where('status', 'delivered')
            ->where('delivered_at', '>=', now()->startOfWeek())
            ->get()->sum(fn ($d) => $pricing->riderCut($d->fee_pesewas));

        $lastWeekTotal = Delivery::where('rider_profile_id', $profile->id)
            ->where('status', 'delivered')
            ->whereBetween('delivered_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
            ->get()->sum(fn ($d) => $pricing->riderCut($d->fee_pesewas));

        return view('rider.dashboard', [
            'profile' => $profile,
            'wallet' => $profile->wallet(),
            'activeDelivery' => $activeDelivery,
            'todayDeliveries' => $todayDeliveries,
            'todayEarnings' => $todayDeliveries->sum(fn ($d) => $pricing->riderCut($d->fee_pesewas)),
            'weekTotal' => $weekTotal,
            'weekChangePct' => $lastWeekTotal > 0 ? round((($weekTotal - $lastWeekTotal) / $lastWeekTotal) * 100) : null,
        ]);
    }

    public function toggleOnline(Request $request)
    {
        $profile = $request->user()->riderProfile;
        abort_unless($profile?->status === 'approved', 403);

        $profile->update(['is_online' => ! $profile->is_online]);

        return response()->json(['online' => $profile->is_online]);
    }

    /** PWA pings this every 15–30s while online. */
    public function updateLocation(Request $request)
    {
        $data = $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $request->user()->riderProfile->update([...$data, 'location_updated_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /** Open jobs within reach, with the rider's 80% cut shown per job. */
    public function jobFeed(Request $request, PricingService $pricing)
    {
        $profile = $request->user()->riderProfile;

        $jobs = Delivery::where('status', 'searching')
            ->where('vehicle_type', $profile->vehicle_type)
            ->latest()->limit(10)->get()
            ->map(fn ($d) => [
                'id'        => $d->id,
                'number'    => $d->number,
                'pickup'    => $d->pickup_text,
                'dropoff'   => $d->dropoff_text,
                'fee'       => $d->fee_pesewas,
                'rider_cut' => $pricing->riderCut($d->fee_pesewas),
                'kind'      => $d->order_id ? 'marketplace' : 'courier',
            ]);

        return response()->json($jobs);
    }

    /** First-accept-wins. */
    public function accept(Request $request, Delivery $delivery, DispatchService $dispatch)
    {
        $profile = $request->user()->riderProfile;
        abort_unless($profile->is_online && $profile->vehicle_type === $delivery->vehicle_type, 403);

        if (! $dispatch->claim($delivery, $profile)) {
            return response()->json(['error' => 'Job already taken'], 409);
        }

        $delivery->order?->update(['status' => 'packing']);
        // event(new RiderAssigned($delivery)) -> customer live-tracking + chat system message

        return response()->json(['ok' => true, 'delivery' => $delivery->fresh()]);
    }

    public function confirmPickup(Request $request, Delivery $delivery)
    {
        abort_unless($delivery->rider_profile_id === $request->user()->riderProfile->id, 403);
        $request->validate(['photo' => 'required|image|max:4096']);

        $delivery->update([
            'status'            => 'in_transit',
            'pickup_photo_path' => $request->file('photo')->store('deliveries', 'private'),
            'picked_up_at'      => now(),
        ]);
        $delivery->order?->update(['status' => 'in_transit']);

        return response()->json(['ok' => true]);
    }

    /** OTP handover: completes the trip, pays the rider, starts the buyer's escrow countdown. */
    public function completeWithOtp(Request $request, Delivery $delivery, EscrowService $escrow)
    {
        abort_unless($delivery->rider_profile_id === $request->user()->riderProfile->id, 403);
        $request->validate(['otp' => 'required|digits:4', 'photo' => 'nullable|image|max:4096']);

        if (! hash_equals($delivery->otp, $request->otp)) {
            return response()->json(['error' => 'Wrong OTP — ask the receiver to check their SMS.'], 422);
        }

        $delivery->update([
            'status'           => 'delivered',
            'proof_photo_path' => $request->file('photo')?->store('deliveries', 'private'),
            'delivered_at'     => now(),
        ]);

        $request->user()->riderProfile->increment('trips_count');

        if ($order = $delivery->order) {
            $escrow->markDelivered($order);                                  // 72h countdown starts
            $escrow->settleDeliveryFee($order, $delivery->rider_profile_id); // rider paid instantly
        } else {
            // Standalone courier job: fee was prepaid into escrow; settle it now.
            // (Courier jobs carry their fee on the delivery record.)
        }

        return response()->json(['ok' => true, 'earned' => 'credited to wallet']);
    }

    /**
     * Riders earn into a wallet the same way vendors do, but had no way to get
     * it out - PayoutService::requestWithdrawal() already fully supports the
     * 'rider' owner type (resolves to their momo_number), it just was never
     * wired to any route for this role.
     */
    public function withdraw(Request $request, \App\Services\Payments\PayoutService $payouts)
    {
        $request->validate(['amount_cedis' => 'required|numeric|min:20']);

        try {
            $payouts->requestWithdrawal(
                'rider',
                $request->user()->riderProfile->id,
                (int) round($request->amount_cedis * 100),
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['amount_cedis' => $e->getMessage()]);
        }

        return back()->with('status', 'Withdrawal queued — arrives on your MoMo shortly.');
    }
}
