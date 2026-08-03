<?php

namespace Tests\Feature;

use App\Models\CourierRate;
use App\Models\DeliveryRate;
use App\Models\IntercityRate;
use App\Services\Delivery\CourierQuoteService;
use App\Services\Delivery\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class DeliveryPricingModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        DeliveryRate::create(['vehicle_type' => 'motorbike', 'base_pesewas' => 1000, 'per_km_pesewas' => 200, 'min_fare_pesewas' => 1800]);
        DeliveryRate::create(['vehicle_type' => 'pickup', 'base_pesewas' => 3000, 'per_km_pesewas' => 450, 'min_fare_pesewas' => 6000]);
    }

    public function test_bulky_items_cannot_be_quoted_on_a_motorbike(): void
    {
        $this->expectException(InvalidArgumentException::class);
        app(PricingService::class)->quote('motorbike', 5.0, 'bulky');
    }

    public function test_bulky_items_quote_fine_on_a_pickup(): void
    {
        $fee = app(PricingService::class)->quote('pickup', 5.0, 'bulky');
        $this->assertEquals((int) round(max(6000, 3000 + 450 * 5) * 1.30), $fee);
    }

    public function test_volumetric_weight_beats_actual_for_light_bulky_craft(): void
    {
        // The bolga basket case: 1.2 kg actual, 45x45x35 cm -> 14.2 kg chargeable.
        $kg = app(CourierQuoteService::class)->chargeableKg(1.2, 45, 45, 35);
        $this->assertEquals(14.2, $kg);
    }

    public function test_over_tier_weight_bills_per_extra_kg_instead_of_failing(): void
    {
        CourierRate::create(['carrier' => 'dhl', 'zone' => 'UK/Europe',
            'max_kg' => 2, 'price_pesewas' => 98000, 'per_extra_kg_pesewas' => 0, 'eta_days_min' => 3, 'eta_days_max' => 6]);
        CourierRate::create(['carrier' => 'dhl', 'zone' => 'UK/Europe',
            'max_kg' => 5, 'price_pesewas' => 175000, 'per_extra_kg_pesewas' => 16000, 'eta_days_min' => 3, 'eta_days_max' => 6]);

        $quotes = app(CourierQuoteService::class)->quotes('UK/Europe', 8.0);

        // 175000 + 3 extra kg x 16000 = 223000 — quoted, not silently dropped.
        $this->assertEquals(223000, $quotes[0]['fee']);
        $this->assertEquals(8.0, $quotes[0]['chargeable_kg']);
    }

    public function test_intercity_door_to_door_adds_two_local_legs(): void
    {
        IntercityRate::create(['origin_city' => 'Kumasi', 'destination_city' => 'Accra',
            'small_pesewas' => 4500, 'large_pesewas' => 7500, 'bulky_pesewas' => 15000,
            'local_leg_pesewas' => 1200, 'local_leg_bulky_pesewas' => 2500]);

        $pricing = app(PricingService::class);
        $this->assertEquals(4500, $pricing->intercityQuote('Kumasi', 'Accra', 'small', doorToDoor: false)['fee']);
        $this->assertEquals(4500 + 2400, $pricing->intercityQuote('Kumasi', 'Accra', 'small')['fee']);
        $this->assertEquals(15000 + 5000, $pricing->intercityQuote('Kumasi', 'Accra', 'bulky')['fee']);
    }
}
