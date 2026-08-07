<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\LedgerEntry;
use App\Services\Payments\PayoutService;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    /** Where Okatakyie sends the vendor's money after every escrow release. */
    public function updatePayoutMethod(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'settlement_network'      => 'required|in:mtn,telecel,at,bank',
            'settlement_momo_number'  => 'required_unless:settlement_network,bank|nullable|string|max:20',
            'settlement_bank_details' => 'required_if:settlement_network,bank|nullable|string|max:190',
        ]);

        $request->user()->vendorProfile->update($data);

        return back()->with('status', 'Payout method saved — releases will be sent here automatically.');
    }

    public function index(Request $request)
    {
        $profile = $request->user()->vendorProfile;

        // Introductory-rate transparency: vendors watch the 10% runway in real time.
        $released  = \App\Models\Order::where('status', 'released')->whereNotNull('parent_id')->count();
        $threshold = (int) config('marketplace.intro_purchase_threshold');

        return view('vendor.earnings', [
            'introRate' => [
                'active'    => $released < $threshold,
                'released'  => $released,
                'threshold' => $threshold,
                'remaining' => max(0, $threshold - $released),
            ],
            'wallet'  => $profile->wallet(),
            'entries' => LedgerEntry::where('account', 'vendor')
                            ->where('holder_id', $profile->id)
                            ->latest('created_at')->paginate(25),
        ]);
    }

    public function withdraw(Request $request, PayoutService $payouts)
    {
        $request->validate(['amount_cedis' => 'required|numeric|min:20']);

        try {
            $payouts->requestWithdrawal(
                'vendor',
                $request->user()->vendorProfile->id,
                (int) round($request->amount_cedis * 100),
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['amount_cedis' => $e->getMessage()]);
        }

        return back()->with('status', 'Withdrawal queued — arrives on your MoMo shortly.');
    }
}
