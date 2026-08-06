@extends('layouts.admin')
@section('title', 'Growth Engine')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Growth Engine') }}</h1><div class="sub">{{ __('Every campaign spend is approved by a human before it goes live.') }}</div></div>
</div>

<div class="kpis reveal">
  <div class="kpi"><label>{{ __('Referrals Invited') }}</label><div class="v">{{ $referral_totals['invited'] }}</div></div>
  <div class="kpi"><label>{{ __('Referrals Qualified') }}</label><div class="v">{{ $referral_totals['qualified'] }}</div></div>
  <div class="kpi"><label>{{ __('Rewards Paid') }}</label><div class="v">@price($referral_totals['rewards_paid_pesewas'])</div></div>
</div>

<div class="panelbox reveal">
  <h2>{{ __('Draft Campaigns — Awaiting Approval') }}</h2>
  @if ($draft_campaigns->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No draft campaigns right now.') }}</p>
  @else
    @foreach ($draft_campaigns as $campaign)
      <div class="act" style="flex-direction:column;align-items:stretch;gap:10px">
        <div style="display:flex;justify-content:space-between">
          <b>{{ $campaign->headline ?? __('(no headline yet)') }}</b>
          <span class="pill p-new">{{ ucfirst($campaign->goal) }}</span>
        </div>
        <p style="color:var(--muted);font-size:13px">{{ $campaign->primary_text ?? __('(no ad copy yet)') }}</p>
        <form method="POST" action="{{ route('admin.growth.approve', $campaign) }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
          @csrf
          <label style="font-size:12px;color:var(--muted)">{{ __('Daily budget (pesewas)') }}
            <input type="number" name="daily_budget_pesewas" value="{{ $campaign->daily_budget_pesewas }}" style="background:var(--void);border:1px solid rgba(255,255,255,.15);border-radius:6px;padding:6px 10px;color:var(--ivory);width:110px;margin-left:6px">
          </label>
          <button type="submit" class="btn btn-gold mini">{{ __('Approve') }}</button>
        </form>
      </div>
    @endforeach
  @endif
</div>

<div class="panelbox reveal">
  <h2>{{ __('Live Campaigns') }}</h2>
  @if ($live_campaigns->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No live or partially-live campaigns.') }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Campaign') }}</th><th>{{ __('Goal') }}</th><th>{{ __('Budget/day') }}</th><th>{{ __('Status') }}</th><th></th></tr>
      @foreach ($live_campaigns as $campaign)
        <tr>
          <td>{{ $campaign->headline ?? '—' }}</td>
          <td>{{ ucfirst($campaign->goal) }}</td>
          <td class="price">@price($campaign->daily_budget_pesewas)</td>
          <td><span class="pill {{ $campaign->status === 'live' ? 'p-ok' : 'p-warn' }}">{{ ucfirst($campaign->status) }}</span></td>
          <td>
            @if ($campaign->status !== 'live')
              <form method="POST" action="{{ route('admin.growth.launch', $campaign) }}">
                @csrf
                <button type="submit" class="btn btn-ghost mini">{{ __('Launch') }}</button>
              </form>
            @endif
          </td>
        </tr>
      @endforeach
    </table>
  @endif
</div>

@push('styles')
<style>
</style>
@endpush
@endsection
