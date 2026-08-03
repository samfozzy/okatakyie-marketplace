<?php

namespace App\Services\Growth;

use App\Models\StoreCredit;
use Illuminate\Support\Facades\DB;

/** Store credit — rewards paid as on-platform credit, recorded in the ledger. */
class StoreCreditService
{
    public function grant(int $userId, int $pesewas, string $reason): StoreCredit
    {
        return DB::transaction(fn () => StoreCredit::create([
            'user_id' => $userId, 'amount_pesewas' => $pesewas,
            'reason' => $reason, 'balance_after' => $this->balance($userId) + $pesewas,
        ]));
    }

    public function balance(int $userId): int
    {
        return (int) StoreCredit::where('user_id', $userId)->sum('amount_pesewas');
    }
}
