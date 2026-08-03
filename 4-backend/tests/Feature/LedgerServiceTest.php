<?php

namespace Tests\Feature;

use App\Models\LedgerEntry;
use App\Services\Payments\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class LedgerServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_balanced_transaction_posts_both_legs(): void
    {
        $txn = app(LedgerService::class)->post([
            ['account' => 'gateway', 'holder_id' => null, 'direction' => 'debit',  'amount' => 10000],
            ['account' => 'escrow',  'holder_id' => null, 'direction' => 'credit', 'amount' => 10000],
        ], 'order', 1, 'test hold');

        $this->assertDatabaseCount('ledger_entries', 2);
        $this->assertEquals(2, LedgerEntry::where('txn_uuid', $txn)->count());
    }

    public function test_unbalanced_transaction_throws_and_writes_nothing(): void
    {
        $this->expectException(InvalidArgumentException::class);

        try {
            app(LedgerService::class)->post([
                ['account' => 'gateway', 'holder_id' => null, 'direction' => 'debit',  'amount' => 10000],
                ['account' => 'escrow',  'holder_id' => null, 'direction' => 'credit', 'amount' => 9999],
            ], 'order', 1, 'off by one pesewa');
        } finally {
            $this->assertDatabaseCount('ledger_entries', 0);
        }
    }

    public function test_wallet_sync_derives_balance_from_ledger(): void
    {
        $ledger = app(LedgerService::class);
        $ledger->post([
            ['account' => 'escrow', 'holder_id' => null, 'direction' => 'debit',  'amount' => 40000],
            ['account' => 'vendor', 'holder_id' => 7,    'direction' => 'credit', 'amount' => 40000],
        ], 'order', 1);
        $ledger->post([
            ['account' => 'vendor',  'holder_id' => 7,    'direction' => 'debit',  'amount' => 15000],
            ['account' => 'gateway', 'holder_id' => null, 'direction' => 'credit', 'amount' => 15000],
        ], 'payout', 1);

        $wallet = $ledger->syncWallet('vendor', 7);
        $this->assertEquals(25000, $wallet->available_pesewas);
    }
}
