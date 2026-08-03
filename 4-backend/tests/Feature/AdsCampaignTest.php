<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\AdCampaign;
use App\Services\Growth\AdsCampaignAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdsCampaignTest extends TestCase
{
    use RefreshDatabase;

    /** @test */ public function an_unapproved_campaign_cannot_launch()
    {
        $c = AdCampaign::create(['goal'=>'test','status'=>'draft','platforms'=>['meta']]);
        $r = (new AdsCampaignAssistant())->launch($c);
        $this->assertFalse($r['ok']);   // spend is gated on human approval
    }
}
