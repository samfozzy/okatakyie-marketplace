<?php

namespace App\Services\Delivery;

use App\Models\DeliveryRate;
use App\Models\IntercityRate;

/**
 * Same-city fee = max(min_fare, base + per_km × road_km) × size factor.
 *
 * RIDER SOLVENCY MODEL (July 2026, petrol GH₵14/L, diesel GH₵15/L) — the rule
 * that keeps the job feed alive: the rider's 80% share of per_km must EXCEED
 * their deadhead-adjusted operating cost per paid km, so profit rises with
 * distance instead of falling:
 *
 *   motorbike: cost ≈ GH₵1.03/km driven × 1.4 deadhead = 1.45/paid km  < 80%×2.00 = 1.60 ✓
 *   pickup:    cost ≈ GH₵2.45/km driven × 1.35         = 3.31/paid km  < 80%×4.50 = 3.60 ✓
 *   truck:     cost ≈ GH₵4.80/km driven × 1.30         = 6.24/paid km  < 80%×8.50 = 6.80 ✓
 *
 * Minimum fares protect short hops (a 1.5 km job is still ~20 min of work), and
 * mirror Yango's Accra structure (pickup fee + tiered per-km + paid waiting).
 * Re-run this math whenever NPA fuel windows move rates materially; all numbers
 * are admin-editable in delivery_rates.
 */
class PricingService
{
    private const SIZE_FACTORS = [
        'envelope' => 1.00,
        'small'    => 1.00,
        'large'    => 1.15,   // strapped box on a moto is fine; more handling on 4 wheels
        'bulky'    => 1.30,
    ];

    /**
     * SIZE -> VEHICLE ELIGIBILITY. The old model let a "bulky" stool ride a
     * motorbike with a 1.3x multiplier — physically absurd and a trust-killer
     * when the rider arrives and refuses. Bulky forces four wheels.
     */
    public const ELIGIBILITY = [
        'envelope' => ['motorbike', 'pickup', 'truck'],
        'small'    => ['motorbike', 'pickup', 'truck'],
        'large'    => ['motorbike', 'pickup', 'truck'],
        'bulky'    => ['pickup', 'truck'],
    ];

    public function vehiclesFor(string $packageSize): array
    {
        return self::ELIGIBILITY[$packageSize] ?? ['pickup', 'truck'];
    }

    public function quote(string $vehicleType, float $roadKm, string $packageSize = 'small'): int
    {
        if (! in_array($vehicleType, $this->vehiclesFor($packageSize), true)) {
            throw new \InvalidArgumentException(
                ucfirst($packageSize) . " items cannot travel by {$vehicleType} — choose " . implode(' or ', $this->vehiclesFor($packageSize)) . '.');
        }

        $rate   = DeliveryRate::where('vehicle_type', $vehicleType)->firstOrFail();
        $factor = self::SIZE_FACTORS[$packageSize] ?? 1.0;

        $metered = $rate->base_pesewas + (int) round($rate->per_km_pesewas * $roadKm);
        $fee     = max($rate->min_fare_pesewas, $metered) * $factor;

        return (int) round($fee);
    }

    /** Paid waiting beyond the free window (loading, gate delays) — Yango-style. */
    public function waitFee(string $vehicleType, int $waitedMinutes): int
    {
        $rate = DeliveryRate::where('vehicle_type', $vehicleType)->firstOrFail();
        $billable = max(0, $waitedMinutes - $rate->free_wait_minutes);

        return $billable * $rate->wait_per_min_pesewas;
    }

    /**
     * Inter-city pricing, made explicit so nothing is hidden in an "ad hoc" number:
     *
     *   hub-to-hub    = corridor rate (customer collects at our partner depot)
     *   door-to-door  = corridor rate + local leg x 2 (rider collection at origin
     *                   + rider delivery at destination; bulky legs cost more
     *                   because they require a pickup/truck, not a moto)
     *
     * Corridor rates are flat consolidated-route prices — NEVER per-km rider math
     * (250 km at moto rates would be GH₵510; the bus corridor is GH₵45).
     */
    public function intercityQuote(string $origin, string $destination,
        string $packageSize = 'small', bool $doorToDoor = true): ?array
    {
        $rate = IntercityRate::where('is_active', true)
            ->where('origin_city', $origin)->where('destination_city', $destination)
            ->first();

        if (! $rate) {
            return null;
        }

        $corridor = $rate->{match ($packageSize) {
            'bulky' => 'bulky_pesewas',
            'large' => 'large_pesewas',
            default => 'small_pesewas',
        }};

        $legEach = $packageSize === 'bulky' ? $rate->local_leg_bulky_pesewas : $rate->local_leg_pesewas;
        $fee = $doorToDoor ? $corridor + (2 * $legEach) : $corridor;

        return [
            'fee'      => $fee,
            'corridor' => $corridor,
            'service'  => $doorToDoor ? 'door-to-door' : 'hub-to-hub',
            'eta'      => "{$rate->eta_days_min}–{$rate->eta_days_max} days",
        ];
    }

    /** Rider's 80% preview, shown in the job feed before accepting. */
    public function riderCut(int $feePesewas): int
    {
        $platform = intdiv($feePesewas * config('marketplace.delivery_platform_bps'), 10000);

        return $feePesewas - $platform;
    }
}
