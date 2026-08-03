<?php

namespace App\Services\Hubtel;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Thin client over Hubtel's Online Checkout, Transaction Status Check,
 * and Send Money (disbursement) APIs. All amounts are pesewas internally;
 * Hubtel expects cedis with 2dp, so we convert at the boundary only.
 */
class HubtelClient implements \App\Contracts\PaymentGateway
{
    private function basicAuth(): array
    {
        return [config('hubtel.client_id'), config('hubtel.client_secret')];
    }

    /** Create an Online Checkout invoice. Returns ['checkoutUrl' =>, 'checkoutId' =>]. */
    public function createCheckout(string $clientReference, int $amountPesewas, string $description): array
    {
        $response = Http::withBasicAuth(...$this->basicAuth())
            ->acceptJson()
            ->post(config('hubtel.checkout_url'), [
                'totalAmount'       => round($amountPesewas / 100, 2),
                'description'       => $description,
                'callbackUrl'       => config('hubtel.callback_url'),
                'returnUrl'         => config('hubtel.return_url'),
                'cancellationUrl'   => config('hubtel.cancel_url'),
                'merchantAccountNumber' => config('hubtel.merchant_id'),
                'clientReference'   => $clientReference,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Hubtel checkout init failed: ' . $response->body());
        }

        $data = $response->json('data');

        return [
            'checkoutUrl' => $data['checkoutUrl'] ?? throw new RuntimeException('No checkoutUrl in Hubtel response'),
            'checkoutId'  => $data['checkoutId'] ?? null,
        ];
    }

    /**
     * Server-side status check — the source of truth. Used to verify callbacks
     * and by the scheduled sweeper for payments stuck pending (delayed MoMo prompts).
     */
    public function transactionStatus(string $clientReference): array
    {
        $response = Http::withBasicAuth(...$this->basicAuth())
            ->acceptJson()
            ->get(config('hubtel.status_url') . '/' . config('hubtel.merchant_id') . '/status', [
                'clientReference' => $clientReference,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Hubtel status check failed: ' . $response->body());
        }

        return $response->json('data') ?? [];
    }

    /** Disburse a payout to MoMo or bank via Send Money. */
    public function sendMoney(string $destination, int $amountPesewas, string $narration, string $reference): array
    {
        $response = Http::withBasicAuth(...$this->basicAuth())
            ->acceptJson()
            ->post(config('hubtel.send_money_url') . '/' . config('hubtel.merchant_id') . '/send/mobilemoney', [
                'RecipientMsisdn' => $destination,
                'Amount'          => round($amountPesewas / 100, 2),
                'Description'     => $narration,
                'ClientReference' => $reference,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Hubtel send money failed: ' . $response->body());
        }

        return $response->json();
    }
}
