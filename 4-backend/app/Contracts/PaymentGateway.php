<?php

namespace App\Contracts;

/**
 * Single-point-of-failure mitigation: every payment call goes through this
 * contract. HubtelClient is the launch implementation; a FlutterwaveClient or
 * PaystackClient implementing the same three methods can be bound in
 * AppServiceProvider and the entire platform switches gateways without touching
 * escrow, checkout, payout, or webhook logic. See the gateway contingency
 * runbook in the launch checklist.
 */
interface PaymentGateway
{
    /** @return array{checkoutUrl:string, checkoutId:?string} */
    public function createCheckout(string $clientReference, int $amountPesewas, string $description): array;

    public function transactionStatus(string $clientReference): array;

    public function sendMoney(string $destination, int $amountPesewas, string $narration, string $reference): array;
}
