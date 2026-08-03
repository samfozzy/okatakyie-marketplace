<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\Hubtel\HubtelClient;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Build the order (parent + one sub-order per vendor), then hand off to Hubtel.
     * The customer pays ONE total; the ledger splits it later per sub-order.
     */
    public function pay(Request $request, HubtelClient $hubtel)
    {
        $order = Order::where('uuid', $request->route('uuid'))
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending_payment')
            ->firstOrFail();

        $payment = Payment::create([
            'order_id'       => $order->id,
            'user_id'        => $request->user()->id,
            'purpose'        => 'order',
            'amount_pesewas' => $order->total_pesewas,
            'status'         => 'initiated',
        ]);

        $checkout = $hubtel->createCheckout(
            clientReference: $order->uuid,
            amountPesewas:   $order->total_pesewas,
            description:     "Ɔkatakyie order {$order->number}",
        );

        $payment->update(['hubtel_checkout_id' => $checkout['checkoutId'], 'status' => 'pending']);

        return redirect()->away($checkout['checkoutUrl']);
    }
}
