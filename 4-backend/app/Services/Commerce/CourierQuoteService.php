<?php

namespace App\Services\Commerce;

use App\Models\CourierRate;
use InvalidArgumentException;

/**
 * International quotes from admin-maintained rate tables (blueprint Phase 1;
 * live DHL/FedEx APIs replace the table lookups post-launch with no interface change).
 * SF Express is offered only on the Ghana -> China lane.
 */
class CourierQuoteService
{
    public function quotes(string $destinationCountry, float $weightKg): array
    {
        $zone = $this->zoneFor($destinationCountry);

        $carriers = strcasecmp($destinationCountry, 'China') === 0
            ? ['dhl', 'fedex', 'sf_express']
            : ['dhl', 'fedex'];

        return collect($carriers)->map(function ($carrier) use ($zone, $weightKg) {
            $rate = CourierRate::where('carrier', $carrier)->where('zone', $zone)
                ->where('max_kg', '>=', $weightKg)->orderBy('max_kg')->first();

            return $rate ? [
                'carrier'  => $carrier,
                'price'    => $rate->price_pesewas,
                'eta_days' => "{$rate->eta_days_min}–{$rate->eta_days_max}",
            ] : null;
        })->filter()->values()->all();
    }

    private function zoneFor(string $country): string
    {
        return match (true) {
            strcasecmp($country, 'China') === 0 => 'China',
            in_array($country, ['United Kingdom', 'France', 'Germany', 'Netherlands', 'Italy', 'Spain']) => 'UK/Europe',
            in_array($country, ['United States', 'Canada']) => 'North America',
            in_array($country, ['Nigeria', 'Togo', 'Ivory Coast', 'Burkina Faso']) => 'West Africa',
            default => 'Rest of World',
        };
    }
}
