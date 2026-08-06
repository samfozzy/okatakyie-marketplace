@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Platform Overview') }}</h1><div class="sub">{{ now()->format('l · j F Y') }}</div></div>
</div>

<div class="kpis reveal">
  <div class="kpi"><label>{{ __('GMV Today') }}</label><div class="v">@price($gmv_today)</div></div>
  <div class="kpi"><label>{{ __('Platform Revenue Today') }}</label><div class="v">@price($revenue_today)</div><div class="d" style="color:var(--muted)">{{ __('Sales + delivery commissions') }}</div></div>
  <div class="kpi"><label>{{ __('Escrow Held') }}</label><div class="v">@price($escrow_held)</div></div>
  <div class="kpi"><label>{{ __('Active Riders Online') }}</label><div class="v">{{ $riders_online->sum() }}</div>
    <div class="d" style="color:var(--muted)">
      @foreach ($riders_online as $vehicle => $count)
        {{ ['motorbike' => '🏍', 'pickup' => '🛻', 'truck' => '🚚'][$vehicle] ?? '' }} {{ $count }}@if(!$loop->last) · @endif
      @endforeach
    </div>
  </div>
</div>

<div style="background:rgba(0,200,83,.08);border:1px solid rgba(0,200,83,.3);border-radius:14px;padding:14px 18px;margin-bottom:20px">
  <b style="color:var(--green)">{{ __('North Star') }}:</b> {{ $north_star_weekly_released }} {{ __('escrow-released orders this week') }}
  <span style="color:var(--muted)"> — {{ __('the one number that proves the whole trust loop end to end.') }}</span>
</div>

<div class="cols2">
  <div>
    <div class="panelbox reveal">
      <h2>{{ __('Revenue — Last 7 Days') }}</h2>
      <div class="bars" id="abars"></div>
    </div>

    <div class="panelbox reveal">
      <h2>{{ __('Open Disputes') }} <a href="{{ route('admin.chats.index') }}">{{ __('Chat Oversight →') }}</a></h2>
      @if ($open_disputes->isEmpty())
        <p style="color:var(--muted);padding:14px 0">{{ __('No open disputes right now.') }}</p>
      @else
        <table class="dt">
          <tr><th>{{ __('Order') }}</th><th>{{ __('Value') }}</th><th>{{ __('Status') }}</th><th></th></tr>
          @foreach ($open_disputes as $dispute)
            <tr>
              <td>#{{ $dispute->order->number ?? '—' }}</td>
              <td class="price">@price($dispute->order->total_pesewas ?? 0)</td>
              <td><span class="pill p-warn">{{ __('Disputed · frozen') }}</span></td>
              <td>
                <form method="POST" action="{{ route('admin.disputes.release', $dispute) }}" style="display:inline-block">
                  @csrf
                  <input type="hidden" name="note" value="{{ __('Resolved via admin dashboard') }}">
                  <button type="submit" class="qbtn" style="border-color:#D2A442;color:#D2A442">{{ __('Release') }}</button>
                </form>
                <form method="POST" action="{{ route('admin.disputes.refund', $dispute) }}" style="display:inline-block">
                  @csrf
                  <input type="hidden" name="note" value="{{ __('Resolved via admin dashboard') }}">
                  <button type="submit" class="qbtn" style="border-color:var(--green);color:var(--green)">{{ __('Refund') }}</button>
                </form>
              </td>
            </tr>
          @endforeach
        </table>
      @endif
    </div>

    @if ($stale_jobs->isNotEmpty())
    <div class="panelbox reveal">
      <h2>{{ __('Stale Delivery Jobs') }}</h2>
      <table class="dt">
        <tr><th>{{ __('Trip') }}</th><th>{{ __('Route') }}</th><th>{{ __('Fee') }}</th></tr>
        @foreach ($stale_jobs as $job)
          <tr>
            <td>#{{ $job->number }}</td>
            <td>{{ $job->pickup_text }} → {{ $job->dropoff_text }}</td>
            <td class="price">@price($job->fee_pesewas)</td>
          </tr>
        @endforeach
      </table>
    </div>
    @endif
  </div>

  <div>
    <div class="panelbox reveal">
      <h2>{{ __('Pending Approvals') }}</h2>
      <div class="act">
        <span class="dotc" style="background:var(--blue);box-shadow:0 0 8px var(--blue)"></span>
        <div><b>{{ __('Vendors awaiting KYC review:') }}</b> {{ $pending_vendors }}
          @if ($pending_vendors > 0)
            <br><a href="{{ route('admin.vendors.pending') }}" class="btn btn-gold mini" style="margin-top:8px;display:inline-block">{{ __('Review Vendors') }}</a>
          @endif
        </div>
      </div>
      <div class="act" style="border:0">
        <span class="dotc" style="background:var(--orange);box-shadow:0 0 8px var(--orange)"></span>
        <div><b>{{ __('Riders awaiting approval:') }}</b> {{ $pending_riders }}</div>
      </div>
    </div>

    <div class="panelbox reveal">
      <h2>{{ __('Quick Links') }}</h2>
      <div style="display:flex;flex-direction:column;gap:10px">
        <a href="{{ route('admin.growth') }}" class="btn btn-ghost" style="justify-content:flex-start">📣 {{ __('Growth Engine') }}</a>
        <a href="{{ route('admin.intelligence') }}" class="btn btn-ghost" style="justify-content:flex-start">🧠 {{ __('Intelligence Layer') }}</a>
        <a href="{{ route('admin.chats.index') }}" class="btn btn-ghost" style="justify-content:flex-start">💬 {{ __('Chat Oversight') }}</a>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
const d = @json($revenue_week->map(fn($r) => [$r->d, $r->s / 100]));
const mx = Math.max(1, ...d.map(x => x[1]));
document.getElementById('abars').innerHTML = d.map(x =>
  `<div class="bar" style="height:${x[1]/mx*100}%"><b>₵${x[1].toLocaleString()}</b><i>${x[0]}</i></div>`
).join('');
</script>
@endpush
@endsection
