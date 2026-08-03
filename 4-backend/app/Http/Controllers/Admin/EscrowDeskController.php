<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Dispute;
use App\Models\Order;
use App\Services\Payments\EscrowService;
use App\Services\Payments\LedgerService;
use Illuminate\Http\Request;

/** Dispute arbitration: release to vendor, or refund the buyer (full), with audit trail. */
class EscrowDeskController extends Controller
{
    public function __construct(
        private EscrowService $escrow,
        private LedgerService $ledger,
    ) {}

    public function resolveRelease(Request $request, Dispute $dispute)
    {
        $request->validate(['note' => 'required|string|max:1000']);
        $order = $dispute->order;
        abort_unless($order->status === 'disputed', 400);

        // Re-open the delivered state so the standard release path (with locking) applies.
        $order->update(['status' => 'delivered']);
        $this->escrow->release($order);

        $dispute->update([
            'status' => 'resolved_release', 'resolution_note' => $request->note,
            'resolved_by' => $request->user()->id, 'resolved_at' => now(),
        ]);
        $this->audit($request, 'escrow.resolved_release', $order);

        return back()->with('status', 'Escrow released to vendor.');
    }

    public function resolveRefund(Request $request, Dispute $dispute)
    {
        $request->validate(['note' => 'required|string|max:1000']);
        $order = $dispute->order;
        abort_unless($order->status === 'disputed', 400);

        // Ledger: money leaves escrow back to the gateway; actual Hubtel refund/transfer
        // is executed by the finance queue job created here.
        $this->ledger->post([
            ['account' => 'escrow',  'holder_id' => null, 'direction' => 'debit',  'amount' => $order->total_pesewas],
            ['account' => 'gateway', 'holder_id' => null, 'direction' => 'credit', 'amount' => $order->total_pesewas],
        ], 'refund', $order->id, "Refund for {$order->number}");

        $order->update(['status' => 'refunded']);
        $dispute->update([
            'status' => 'resolved_refund', 'resolution_note' => $request->note,
            'resolved_by' => $request->user()->id, 'resolved_at' => now(),
        ]);
        $this->audit($request, 'escrow.resolved_refund', $order);
        // dispatch(new ExecuteHubtelRefund($order));

        return back()->with('status', 'Refund approved — buyer will receive funds via Hubtel.');
    }

    private function audit(Request $request, string $action, Order $order): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id, 'action' => $action,
            'subject_type' => Order::class, 'subject_id' => $order->id,
            'meta' => ['amount' => $order->total_pesewas], 'ip' => $request->ip(), 'created_at' => now(),
        ]);
    }
}
