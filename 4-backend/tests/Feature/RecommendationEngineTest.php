<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Services\Intelligence\RecommendationEngine;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RecommendationEngineTest extends TestCase
{
    use RefreshDatabase;

    /** @test */ public function it_recommends_from_content_when_no_orders_exist()
    {
        $cat = 1;
        $target = Product::factory()->create(['status'=>'active','category_id'=>$cat,'price_pesewas'=>50000]);
        Product::factory()->count(4)->create(['status'=>'active','category_id'=>$cat,'price_pesewas'=>52000]);
        $r = (new RecommendationEngine())->forProduct($target, 3);
        $this->assertSame('similar items', $r['basis']);       // cold-start tier, honestly labelled
        $this->assertNotEmpty($r['products']);
    }
}
