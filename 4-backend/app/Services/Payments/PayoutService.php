<?php

namespace App\Services\Payments;

use App\Models\Payout;
use App\Models\RiderProfile;
use App\Models\VendorProfile;
use App\Services\Hubtel\HubtelClient;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Wallet withdrawals to MoMo via Hubtel Send Money, ledgered atomically. */
class PayoutService
{
    // Payouts above this need a second admin approval (four-eyes).
    private const APPROVAL_THRESHOLD_PESEWAS = 500000; // GH₵5,000

    public function __construct(
        private LedgerService $ledger,
        private HubtelClient $hubtel,
    ) {}

    public function requestWithdrawal(string $ownerType, int $ownerId, int $amountPesewas): Payout
    {
        if ($amountPesewas < config('marketplace.min_withdrawal_pesewas')) {
            throw new InvalidArgumentException('Below minimum withdrawal of GH₵20.');
        }

        return DB::transaction(function () use ($ownerType, $ownerId, $amountPesewas) {
            $wallet = $this->ledger->syncWallet($ownerType, $ownerId); // fresh balance from ledger

            if ($wallet->available_pesewas < $amountPesewas) {
                throw new InvalidArgumentException('Insufficient available balance.');
            }

            $destination = $ownerType === 'vendor'
                ? VendorProfile::findOrFail($ownerId)->user->phone
                : RiderProfile::findOrFail($ownerId)->momo_number;

            // Debit the wallet immediately so a second request can't double-spend.
            $this->ledger->post([
                ['account' => $ownerType, 'holder_id' => $ownerId, 'direction' => 'debit',  'amount' => $amountPesewas],
                ['account' => 'gateway',  'holder_id' => null,     'direction' => 'credit', 'amount' => $amountPesewas],
            ], 'payout', 0, 'Withdrawal hold');

            $this->ledger->syncWallet($ownerType, $ownerId);

            return Payout::create([
                'owner_type'     => $ownerType,
                'owner_id'       => $ownerId,
                'amount_pesewas' => $amountPesewas,
                'destination'    => 'momo:' . $destination,
                'status'         => $amountPesewas >= self::APPROVAL_THRESHOLD_PESEWAS ? 'queued' : 'processing',
            ]);
        });
    }

    /** Executed by the queue worker (and the Admin "Run Payout Batch" button). */
    public function execute(Payout $payout): void
    {
        if ($payout->status !== 'processing') {
            return;
        }

        try {
            $result = $this->hubtel->sendMoney(
                destination:    str_replace('momo:', '', $payout->destination),
                amountPesewas:  $payout->amount_pesewas,
                narration:      'Okatakyie payout',
                reference:      'PO-' . $payout->id,
            );

            $payout->update([
                'status'             => 'sent',
                'hubtel_transfer_id' => data_get($result, 'Data.TransactionId'),
                'sent_at'            => now(),
            ]);
        } catch (\Throwable $e) {
            // Reverse the hold so the money returns to the wallet, then flag for retry.
            $this->ledger->post([
                ['account' => 'gateway',           'holder_id' => null,             'direction' => 'debit',  'amount' => $payout->amount_pesewas],
                ['account' => $payout->owner_type, 'holder_id' => $payout->owner_id, 'direction' => 'credit', 'amount' => $payout->amount_pesewas],
            ], 'payout', $payout->id, 'Failed payout reversal');
            $this->ledger->syncWallet($payout->owner_type, $payout->owner_id);

            $payout->update(['status' => 'failed', 'failure_reason' => $e->getMessage()]);
        }
    }
}
