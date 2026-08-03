<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Services\Growth\ReferralEngine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReferralEngineTest extends TestCase
{
    use RefreshDatabase;

    /** @test */ public function you_cannot_refer_yourself()
    {
        $u = User::factory()->create();
        $engine = new ReferralEngine();
        $code = $engine->codeFor($u);
        $this->assertNull($engine->register($code, $u));   // self-referral rejected
    }

    /** @test */ public function a_new_user_can_only_be_referred_once()
    {
        $engine = new ReferralEngine();
        $a = User::factory()->create(); $b = User::factory()->create(); $c = User::factory()->create();
        $this->assertNotNull($engine->register($engine->codeFor($a), $c));
        $this->assertNull($engine->register($engine->codeFor($b), $c)); // already referred
    }

    /** @test */ public function reward_is_not_released_until_a_real_order_completes()
    {
        $engine = new ReferralEngine();
        $a = User::factory()->create(); $b = User::factory()->create();
        $ref = $engine->register($engine->codeFor($a), $b);
        $this->assertSame('pending', $ref->status);   // no reward on signup alone
    }
}
