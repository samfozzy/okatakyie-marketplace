<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\VendorProfile;
use App\Services\Hubtel\HubtelClient;
use App\Services\Payments\EscrowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Hubtel server-to-server callback. Golden rules:
 *  1. NEVER trust the callback body alone — re-verify with the Status Check API.
 *  2. Idempotent — duplicate callbacks are no-ops.
 *  3. The browser return URL never marks anything paid; only this path does.
 *
 * Handles both purposes: order payments (uuid reference) and
 * vendor registration fees (VREG-... reference).
 */
class HubtelCallbackController extends Controller
{
    public function __invoke(Request $request, HubtelClient $hubtel, EscrowService $escrow)
    {
        $reference = data_get($request->all(), 'Data.ClientReference')
            ?? data_get($request->all(), 'data.clientReference');

        if (! $reference) {
            Log::warning('Hubtel callback without clientReference', $request->all());
            return response()->json(['ok' => true]);
        }

        $status = $hubtel->transactionStatus($reference);
        if (strcasecmp($status['status'] ?? '', 'Paid') !== 0) {
            return response()->json(['ok' => true]);
        }

        return Str::startsWith($reference, 'VREG-')
            ? $this->handleVendorRegistration($reference, $status)
            : $this->handleOrder($reference, $status, $escrow);
    }

    private function handleOrder(string $reference, array $status, EscrowService $escrow)
    {
        $order = Order::where('uuid', $reference)->first();
        if (! $order || $order->status !== 'pending_payment') {
            return response()->json(['ok' => true]); // unknown or already processed
        }

        $paidPesewas = (int) round(((float) ($status['amount'] ?? 0)) * 100);
        if ($paidPesewas < $order->total_pesewas) {
            Log::error("Hubtel amount mismatch on {$order->number}: {$paidPesewas} < {$order->total_pesewas}");
            return response()->json(['ok' => true]); // flagged at the reconciliation desk
        }

        Payment::where('order_id', $order->id)->latest()->first()?->update([
            'status' => 'paid',
            'channel' => $status['paymentMethod'] ?? null,
            'hubtel_transaction_id' => $status['transactionId'] ?? null,
            'callback_payload' => $status,
            'paid_at' => now(),
        ]);

        $escrow->hold($order);
        $order->children()->update(['status' => 'paid', 'paid_at' => now()]);

        // Was previously just a comment here ("event(new OrderPaid($order)) ->
        // Medaase popup email + vendor notifications") - the Mailable and its
        // view were fully built (app/Mail/MedaaseOrderConfirmation.php,
        // emails/medaase.blade.php) but nothing ever actually called them, so
        // no customer who completed an order was ever emailed a confirmation.
        // No Event/Listener class exists for this yet, so sending directly
        // here matches how every other email in this app is sent (see the
        // scheduled commands in app/Console/Commands/).
        \Illuminate\Support\Facades\Mail::to($order->user)
            ->queue(new \App\Mail\MedaaseOrderConfirmation($order));

        return response()->json(['ok' => true]);
    }

    private function handleVendorRegistration(string $reference, array $status)
    {
        $payment = Payment::where('hubtel_checkout_id', $reference)
            ->where('purpose', 'vendor_registration')->first();

        if (! $payment || $payment->status === 'paid') {
            return response()->json(['ok' => true]);
        }

        $payment->update([
            'status' => 'paid', 'callback_payload' => $status,
            'hubtel_transaction_id' => $status['transactionId'] ?? null, 'paid_at' => now(),
        ]);

        VendorProfile::where('user_id', $payment->user_id)
            ->where('status', 'pending_payment')
            ->update(['status' => 'pending_kyc', 'registration_paid_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
