<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Dispute;
use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\RiderProfile;
use App\Models\VendorProfile;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            // NORTH STAR: weekly escrow-released orders — the one number that proves
            // the entire trust loop (paid → delivered → confirmed → vendor paid) end to end.
            'north_star_weekly_released' => Order::where('status', 'released')->whereNotNull('parent_id')
                ->where('released_at', '>=', now()->subDays(7))->count(),
            'gmv_today' => Order::whereNull('parent_id')->whereDate('paid_at', today())->sum('total_pesewas'),
            'revenue_today' => LedgerEntry::where('account', 'revenue')->where('direction', 'credit')
                                ->whereDate('created_at', today())->sum('amount_pesewas'),
            'escrow_held' => LedgerEntry::where('account', 'escrow')
                                ->selectRaw("COALESCE(SUM(CASE WHEN direction='credit' THEN amount_pesewas ELSE -amount_pesewas END),0) AS bal")
                                ->value('bal'),
            'riders_online' => RiderProfile::where('is_online', true)
                                ->select('vehicle_type', DB::raw('count(*) as c'))->groupBy('vehicle_type')->pluck('c', 'vehicle_type'),
            'pending_vendors' => VendorProfile::where('status', 'pending_kyc')->count(),
            'pending_riders'  => RiderProfile::where('status', 'pending')->count(),
            'open_disputes'   => Dispute::where('status', 'open')->with('order')->latest()->limit(10)->get(),
            'stale_jobs'      => Delivery::where('status', 'unassigned_alert')->latest()->limit(10)->get(),
            'revenue_week'    => LedgerEntry::where('account', 'revenue')->where('direction', 'credit')
                                ->where('created_at', '>=', now()->subDays(7))
                                ->selectRaw('DATE(created_at) d, SUM(amount_pesewas) s')->groupBy('d')->orderBy('d')->get(),
        ]);
    }
}
