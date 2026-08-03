<?php

namespace App\Services\Delivery;

use App\Models\Delivery;
use App\Models\RiderProfile;
use Illuminate\Support\Collection;

/**
 * Bolt/Yango-style dispatch: search online riders of the matching vehicle type
 * in expanding radii (3 → 7 → 15 km). The job is pushed to each ring's riders
 * (broadcast + push notification); first to accept wins via an atomic claim.
 * If nobody accepts within the timeout, the admin desk is alerted.
 */
class DispatchService
{
    /** Riders eligible for a job, nearest first, ring by ring. */
    public function candidates(Delivery $delivery): Collection
    {
        foreach (config('marketplace.dispatch_radii_km') as $radius) {
            $riders = RiderProfile::onlineNear(
                (float) $delivery->pickup_lat,
                (float) $delivery->pickup_lng,
                $radius,
                $delivery->vehicle_type,
            )->limit(10)->get();

            if ($riders->isNotEmpty()) {
                return $riders;
            }
        }

        return collect();
    }

    /** Atomic claim — two riders tapping Accept at once can't both win. */
    public function claim(Delivery $delivery, RiderProfile $rider): bool
    {
        $claimed = Delivery::where('id', $delivery->id)
            ->where('status', 'searching')
            ->update([
                'status'           => 'assigned',
                'rider_profile_id' => $rider->id,
                'assigned_at'      => now(),
            ]);

        return $claimed === 1;
    }

    /** Called by the scheduler for jobs stuck searching past the timeout. */
    public function escalateStale(): int
    {
        return Delivery::where('status', 'searching')
            ->where('created_at', '<=', now()->subMinutes(config('marketplace.dispatch_timeout_minutes')))
            ->update(['status' => 'unassigned_alert']); // surfaces on the Admin delivery desk
    }
}
