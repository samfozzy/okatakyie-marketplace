<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdCampaign;
use App\Models\Referral;
use Illuminate\Http\Request;
use App\Services\Growth\AdsCampaignAssistant;

/** Admin console for the growth engine. Humans approve every spend. */
class GrowthController extends Controller
{
    public function index()
    {
        return view('admin.growth', [
            'draft_campaigns' => AdCampaign::where('status','draft')->latest()->get(),
            'live_campaigns'  => AdCampaign::whereIn('status',['live','partial'])->latest()->get(),
            'referral_totals' => [
                'invited'   => Referral::count(),
                'qualified' => Referral::where('status','qualified')->count(),
                'rewards_paid_pesewas' => Referral::where('status','qualified')->sum('referrer_reward_pesewas')
                                        + Referral::where('status','qualified')->sum('referee_reward_pesewas'),
            ],
        ]);
    }

    public function approveCampaign(Request $r, AdCampaign $campaign)
    {
        $campaign->update([
            'headline'     => $r->input('headline', $campaign->headline),
            'primary_text' => $r->input('primary_text', $campaign->primary_text),
            'daily_budget_pesewas' => (int) $r->input('daily_budget_pesewas', $campaign->daily_budget_pesewas),
            'status'       => 'approved',
            'approved_by'  => $r->user()->id,
        ]);
        return back()->with('status','Campaign approved. Launch when ready.');
    }

    public function launchCampaign(AdCampaign $campaign, AdsCampaignAssistant $ads)
    {
        $res = $ads->launch($campaign);
        return back()->with('status', ($res['ok'] ?? true) ? 'Campaign sent to ad platforms (created paused for final go-live).' : 'Launch blocked: '.($res['error'] ?? 'unknown'));
    }
}
