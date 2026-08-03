<?php

namespace App\Services\Delivery;

use App\Models\CourierRate;

/**
 * International quotes done the way carriers actually bill:
 *
 *   chargeable_kg = max(actual_kg, volumetric_kg)
 *   volumetric_kg = (length_cm × width_cm × height_cm) / 5000   [IATA divisor]
 *
 * This is decisive for Ghanaian craft: a bolga basket weighing 1.2 kg at
 * 45×45×35 cm has a volumetric weight of 14.2 kg — DHL bills 14.2, not 1.2.
 * Quoting on actual weight alone undercharges by ~10x and the platform (or a
 * furious customer at handover) eats the difference.
 *
 * price = tier price covering chargeable_kg, or, above the top tier:
 *         top tier price + per_extra_kg × (chargeable_kg − top tier max_kg)
 *
 * Seeded prices are conservative ESTIMATES (carriers publish no flat tables;
 * rates are quote-tool based). They are admin-editable and MUST be trued
 * against live MyDHL+/FedEx quotes before international checkout goes live —
 * blocking checklist item. Always display "estimate — exact quote at checkout".
 */
class CourierQuoteService
{
    public const VOLUMETRIC_DIVISOR = 5000;

    public function chargeableKg(float $actualKg, ?int $l = null, ?int $w = null, ?int $h = null): float
    {
        $volumetric = ($l && $w && $h) ? ($l * $w * $h) / self::VOLUMETRIC_DIVISOR : 0;

        return round(max($actualKg, $volumetric), 1);
    }

    /** @return array<int, array{carrier:string, service:string, fee:int, chargeable_kg:float, eta:string}> */
    public function quotes(string $destinationZone, float $actualKg,
        ?int $l = null, ?int $w = null, ?int $h = null): array
    {
        $kg = $this->chargeableKg($actualKg, $l, $w, $h);
        $results = [];

        $byCarrier = CourierRate::where('is_active', true)
            ->where('zone', $destinationZone)
            ->orderBy('max_kg')
            ->get()
            ->groupBy('carrier');

        foreach ($byCarrier as $carrier => $tiers) {
            $tier = $tiers->firstWhere('max_kg', '>=', $kg);

            if ($tier) {
                $fee = $tier->price_pesewas;
            } else {
                $top = $tiers->last();
                if (! $top->per_extra_kg_pesewas) {
                    continue; // carrier can't take this weight
                }
                $fee = $top->price_pesewas
                     + (int) ceil(($kg - (float) $top->max_kg) * $top->per_extra_kg_pesewas);
            }

            $results[] = [
                'carrier'       => strtoupper(str_replace('_', ' ', $carrier)),
                'fee'           => $fee,
                'chargeable_kg' => $kg,
                'eta'           => $tiers->first()->eta_days_min . '–' . $tiers->first()->eta_days_max . ' days',
            ];
        }

        usort($results, fn ($a, $b) => $a['fee'] <=> $b['fee']);

        return $results;
    }
}
