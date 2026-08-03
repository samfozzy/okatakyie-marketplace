<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Services\Payments\EscrowService;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('account.order-tracking', [
            'order'  => $order->load(['items.product', 'events', 'delivery.rider.user', 'vendorProfile']),
        ]);
    }

    /** The big gold button. Releases 80% to the vendor immediately. */
    public function confirmReceipt(Request $request, Order $order, EscrowService $escrow)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'delivered', 400, 'Order is not yet delivered.');

        $escrow->release($order);

        return back()->with('status', 'Medaase! Receipt confirmed — the vendor has been paid.');
    }

    /** Freezes escrow before the window closes; admin arbitrates with chat-log evidence. */
    public function openDispute(Request $request, Order $order, EscrowService $escrow)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'delivered', 400);

        $data = $request->validate([
            'reason'     => 'required|string|min:20|max:3000',
            'evidence.*' => 'nullable|image|max:4096',
        ]);

        // Vendor-side protection: the trust system must guard both directions.
        // (1) The rider's pickup photo and OTP-confirmed proof-of-delivery photo are
        //     attached automatically as the vendor's evidence — the vendor never
        //     starts an arbitration empty-handed.
        // (2) Repeat disputers are flagged for the arbitrator: 2+ prior disputes, or a
        //     dispute rate ≥ 40% across 3+ completed orders, marks the case high-risk.
        $priorDisputes = Dispute::where('opened_by', $request->user()->id)->count();
        $completedOrders = Order::where('user_id', $request->user()->id)
            ->whereNotNull('parent_id')->whereIn('status', ['released', 'refunded', 'disputed'])->count();
        $flagged = $priorDisputes >= 2
            || ($completedOrders >= 3 && $priorDisputes / max(1, $completedOrders) >= 0.4);

        Dispute::create([
            'order_id'  => $order->id,
            'opened_by' => $request->user()->id,
            'reason'    => $data['reason'],
            'evidence_paths' => collect($request->file('evidence', []))
                ->map(fn ($f) => $f->store('disputes', 'private'))->all(),
            'vendor_evidence' => array_filter([
                'pickup_photo'   => $order->delivery?->pickup_photo_path,
                'proof_photo'    => $order->delivery?->proof_photo_path,
                'otp_confirmed_at' => $order->delivery?->delivered_at?->toIso8601String(),
            ]),
            'buyer_flagged' => $flagged,
        ]);

        $escrow->freeze($order);

        return back()->with('status', 'Dispute opened — escrow is frozen and our team is reviewing.');
    }
}
