<?php

namespace App\Services\Delivery;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Road-distance lookup between two GPS pins, used by CheckoutService to quote
 * each vendor's delivery fee (vendor pin -> customer pin).
 *
 * Primary: Google Distance Matrix API (config('services.google_maps.key')) -
 * actual road distance, matching how a rider will really travel.
 *
 * Fallback: Haversine straight-line distance x 1.3. The 1.3 factor is a
 * standard, widely-used approximation for the ratio of road distance to
 * straight-line distance in an urban/peri-urban grid (Accra's road network
 * isn't a straight line between two pins) - honest about being an estimate,
 * not presented as GPS-accurate. Used automatically if the API key isn't
 * configured yet, or if Google's API is unreachable, so checkout still works
 * end-to-end during local development or a temporary API outage.
 */
class DistanceService
{
    private const EARTH_RADIUS_KM = 6371.0;
    private const ROAD_DISTANCE_FACTOR = 1.3;

    public function roadKm(float $originLat, float $originLng, float $destLat, float $destLng): float
    {
        $apiKey = config('services.google_maps.key');

        if ($apiKey) {
            try {
                $response = Http::timeout(5)->get('https://maps.googleapis.com/maps/api/distancematrix/json', [
                    'origins'      => "{$originLat},{$originLng}",
                    'destinations' => "{$destLat},{$destLng}",
                    'units'        => 'metric',
                    'key'          => $apiKey,
                ]);

                $meters = $response->json('rows.0.elements.0.distance.value');

                if ($response->successful() && is_numeric($meters)) {
                    return round($meters / 1000, 2);
                }
            } catch (\Throwable $e) {
                Log::warning('DistanceService: Google Distance Matrix call failed, using Haversine fallback.', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return $this->haversineKm($originLat, $originLng, $destLat, $destLng) * self::ROAD_DISTANCE_FACTOR;
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round(self::EARTH_RADIUS_KM * $c, 2);
    }
}
