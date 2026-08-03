<?php

namespace App\Services\Payments;

use App\Models\LedgerEntry;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Double-entry ledger. Every transaction posts a balanced pair (or set) of legs
 * sharing one txn_uuid. Balances are never mutated directly — the ledger is the
 * source of truth; wallets cache derived balances for fast reads.
 *
 * Accounts:
 *   gateway  — money at Hubtel (customer paid in / paid out)
 *   escrow   — funds held against unreleased orders
 *   revenue  — the platform's earned commission & fees
 *   vendor   — a vendor's balance   (holder_id = vendor_profile_id)
 *   rider    — a rider's balance    (holder_id = rider_profile_id)
 */
class LedgerService
{
    /**
     * @param array<int, array{account:string, holder_id:?int, direction:string, amount:int}> $legs
     */
    public function post(array $legs, string $referenceType, int $referenceId, string $memo = ''): string
    {
        $debits  = collect($legs)->where('direction', 'debit')->sum('amount');
        $credits = collect($legs)->where('direction', 'credit')->sum('amount');

        if ($debits !== $credits) {
            throw new InvalidArgumentException("Unbalanced ledger txn: debits {$debits} != credits {$credits}");
        }

        $txn = (string) Str::uuid();

        DB::transaction(function () use ($legs, $txn, $referenceType, $referenceId, $memo) {
            foreach ($legs as $leg) {
                LedgerEntry::create([
                    'txn_uuid'       => $txn,
                    'account'        => $leg['account'],
                    'holder_id'      => $leg['holder_id'] ?? null,
                    'direction'      => $leg['direction'],
                    'amount_pesewas' => $leg['amount'],
                    'reference_type' => $referenceType,
                    'reference_id'   => $referenceId,
                    'memo'           => $memo,
                    'created_at'     => now(),
                ]);
            }
        });

        return $txn;
    }

    /** Refresh a cached wallet balance from the ledger (also run nightly for all wallets). */
    public function syncWallet(string $ownerType, int $ownerId): Wallet
    {
        $available = LedgerEntry::where('account', $ownerType)->where('holder_id', $ownerId)
            ->selectRaw("COALESCE(SUM(CASE WHEN direction = 'credit' THEN amount_pesewas ELSE -amount_pesewas END), 0) AS bal")
            ->value('bal');

        return Wallet::updateOrCreate(
            ['owner_type' => $ownerType, 'owner_id' => $ownerId],
            ['available_pesewas' => max(0, (int) $available)]
        );
    }
}
