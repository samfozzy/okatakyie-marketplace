<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Order;
use Illuminate\Http\Request;

class VendorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $profile = $request->user()->vendorProfile;

        $subOrders = fn () => Order::where('vendor_profile_id', $profile->id)->whereNotNull('parent_id');

        $salesToday = (clone $subOrders())
            ->whereIn('status', ['paid', 'packing', 'in_transit', 'delivered', 'released'])
            ->whereDate('created_at', today())
            ->sum('total_pesewas');

        $salesYesterday = (clone $subOrders())
            ->whereIn('status', ['paid', 'packing', 'in_transit', 'delivered', 'released'])
            ->whereDate('created_at', today()->subDay())
            ->sum('total_pesewas');

        $wallet = $profile->wallet();

        $avgRating = \App\Models\Review::whereIn('reviewable_id', $profile->products()->pluck('id'))
            ->where('reviewable_type', \App\Models\Product::class)
            ->where('is_approved', true)
            ->avg('rating');

        $reviewCount = \App\Models\Review::whereIn('reviewable_id', $profile->products()->pluck('id'))
            ->where('reviewable_type', \App\Models\Product::class)
            ->where('is_approved', true)
            ->count();

        // Orders needing vendor action: paid (ready to pack/pickup) or in transit (trackable).
        $actionOrders = (clone $subOrders())
            ->whereIn('status', ['paid', 'packing', 'in_transit', 'delivered'])
            ->with(['items', 'address'])
            ->latest()
            ->limit(6)
            ->get();

        // Sales for the last 7 days, for the bar chart.
        $salesByDay = (clone $subOrders())
            ->whereIn('status', ['paid', 'packing', 'in_transit', 'delivered', 'released'])
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as day, SUM(total_pesewas) as total')
            ->groupBy('day')->orderBy('day')->get()
            ->keyBy(fn ($r) => $r->day);

        $last7Days = collect(range(6, 0))->map(function ($daysAgo) use ($salesByDay) {
            $date = now()->subDays($daysAgo);
            $key = $date->format('Y-m-d');
            return ['label' => $date->format('D'), 'total_pesewas' => (int) ($salesByDay[$key]->total ?? 0)];
        });

        // Delivered orders still inside their escrow window (not yet auto-released or confirmed).
        $escrowCountdown = (clone $subOrders())
            ->where('status', 'delivered')
            ->whereNotNull('escrow_release_due_at')
            ->orderBy('escrow_release_due_at')
            ->limit(5)
            ->get();

        $recentConversations = Conversation::where('vendor_profile_id', $profile->id)
            ->with(['messages' => fn ($q) => $q->latest()->limit(1), 'customer:id,name'])
            ->latest('last_message_at')
            ->limit(5)
            ->get();

        return view('vendor.dashboard', [
            'profile' => $profile,
            'salesToday' => $salesToday,
            'salesChangePct' => $salesYesterday > 0 ? round((($salesToday - $salesYesterday) / $salesYesterday) * 100) : null,
            'wallet' => $wallet,
            'avgRating' => $avgRating,
            'reviewCount' => $reviewCount,
            'actionOrders' => $actionOrders,
            'last7Days' => $last7Days,
            'escrowCountdown' => $escrowCountdown,
            'recentConversations' => $recentConversations,
        ]);
    }
}
