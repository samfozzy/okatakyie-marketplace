<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Services\Intelligence\IntentClassifier;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IntentClassifierTest extends TestCase
{
    use RefreshDatabase;
    private IntentClassifier $c;
    protected function setUp(): void { parent::setUp(); $this->c = new IntentClassifier(); }

    /** @test */ public function refund_always_routes_to_a_human()
    {
        $r = $this->c->classify('I want a refund, this is a scam');
        $this->assertSame('escalate_human', $r['intent']);
        $this->assertSame('human', $r['handled_by']);
    }

    /** @test */ public function payment_problems_never_go_to_the_bot()
    {
        $this->assertSame('human', $this->c->classify('I paid but nothing happened')['handled_by']);
    }

    /** @test */ public function it_tolerates_typos()
    {
        // "delivary" / "wher" misspelled
        $r = $this->c->classify('wher is my delivary');
        $this->assertSame('order_status', $r['intent']);
    }

    /** @test */ public function unknown_messages_fall_back_safely_to_general_bot()
    {
        $r = $this->c->classify('xyzzy plugh');
        $this->assertSame('unknown', $r['intent']);
        $this->assertSame('bot', $r['handled_by']);   // safe: general help, not a wrong guess
    }
}
