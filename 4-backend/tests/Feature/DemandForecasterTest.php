<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Services\Intelligence\DemandForecaster;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DemandForecasterTest extends TestCase
{
    use RefreshDatabase;

    /** @test */ public function it_refuses_to_forecast_without_enough_history()
    {
        $p = Product::factory()->create(['status'=>'active']);
        $r = (new DemandForecaster())->forSku($p);
        $this->assertSame('insufficient', $r['confidence']);   // honest: no forecast on thin data
        $this->assertNull($r['detail']);
    }
}
