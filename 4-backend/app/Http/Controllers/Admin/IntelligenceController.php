<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Intelligence\DemandForecaster;
use App\Services\Intelligence\RecommendationEngine;
use Illuminate\Support\Facades\DB;

/** The admin-facing view of the three intelligence models. */
class IntelligenceController extends Controller
{
    public function index(DemandForecaster $demand)
    {
        return view('admin.intelligence', [
            // Reorder alerts — real value once your own shops have sales
            'reorder_alerts' => $demand->reorderAlerts(),

            // Intent routing accuracy from live traffic (builds the training set)
            'intent_volume'  => DB::table('intent_logs')
                ->where('created_at','>=', now()->subDays(30))
                ->selectRaw('intent, count(*) as n, avg(confidence) as conf')
                ->groupBy('intent')->orderByDesc('n')->get(),

            // Data-readiness: how close each learned tier is to unlocking
            'readiness' => [
                'completed_orders' => DB::table('orders')->where('status','completed')->count(),
                'reco_cooccurrence_at' => 50,
                'reco_collaborative_at' => 300,
                'intent_training_rows' => DB::table('intent_logs')->count(),
            ],
        ]);
    }
}
