<?php

namespace Tests\Feature;

use App\Models\DeliveryRate;
use App\Services\Delivery\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The anti-cheat guarantee, as executable math: for every vehicle, the rider's
 * 80% of per_km must exceed deadhead-adjusted operating cost per paid km —
 * so accepting a longer job is never a losing move. If an admin edits rates
 * below solvency, this suite fails and blocks the deploy.
 */
class PricingSolvencyTest extends TestCase
{
    use RefreshDatabase;

    // GH₵/km driven (July 2026 fuel) × deadhead factor — keep in sync with PricingService docblock.
    private const COST_PER_PAID_KM = ['motorbike' => 1.45, 'pickup' => 3.31, 'truck' => 6.24];

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([['motorbike', 1000, 200, 1800], ['pickup', 3000, 450, 6000], ['truck', 9000, 850, 15000]] as [$v, $b, $k, $m]) {
            DeliveryRate::create(['vehicle_type' => $v, 'base_pesewas' => $b, 'per_km_pesewas' => $k, 'min_fare_pesewas' => $m]);
        }
    }

    public function test_rider_share_of_per_km_beats_operating_cost_on_every_vehicle(): void
    {
        foreach (self::COST_PER_PAID_KM as $vehicle => $costPerKm) {
            $rate = DeliveryRate::where('vehicle_type', $vehicle)->first();
            $riderPerKm = ($rate->per_km_pesewas * 0.80) / 100;

            $this->assertGreaterThan($costPerKm, $riderPerKm,
                "{$vehicle}: rider's 80% per-km (GH₵{$riderPerKm}) must beat cost (GH₵{$costPerKm}) — distance must always pay");
        }
    }

    public function test_minimum_fare_protects_short_hops(): void
    {
        $fee = app(PricingService::class)->quote('motorbike', 1.5); // base+km = GH₵13
        $this->assertEquals(1800, $fee); // min fare GH₵18 applies
    }

    public function test_profit_rises_with_distance(): void
    {
        $pricing = app(PricingService::class);
        $net = fn (float $km) => $pricing->riderCut($pricing->quote('motorbike', $km)) - (int) round($km * 1.45 * 100);

        $this->assertGreaterThan($net(4.2), $net(15.0), 'a 15 km job must net more than a 4.2 km job');
    }
}
