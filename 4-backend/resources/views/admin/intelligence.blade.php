@extends('layouts.admin')
@section('title', 'Intelligence Layer')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Intelligence Layer') }}</h1><div class="sub">{{ __('Recommendations, demand forecasting, and intent routing — honest about data readiness.') }}</div></div>
</div>

<div class="panelbox reveal">
  <h2>{{ __('Data Readiness') }}</h2>
  <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:14px;font-size:14px">
    <div>{{ __('Released orders') }}: <b style="color:var(--ivory)">{{ $readiness['completed_orders'] }}</b></div>
    <div>{{ __('Intent training rows (30d)') }}: <b style="color:var(--ivory)">{{ $readiness['intent_training_rows'] }}</b></div>
    <div>{{ __('Co-occurrence recommendations unlock at') }}: <b style="color:var(--ivory)">{{ $readiness['reco_cooccurrence_at'] }} {{ __('orders') }}</b>
      @if ($readiness['completed_orders'] >= $readiness['reco_cooccurrence_at'])
        <span class="pill p-ok" style="margin-left:6px">{{ __('Active') }}</span>
      @else
        <span class="pill p-warn" style="margin-left:6px">{{ $readiness['reco_cooccurrence_at'] - $readiness['completed_orders'] }} {{ __('to go') }}</span>
      @endif
    </div>
    <div>{{ __('Collaborative filtering unlocks at') }}: <b style="color:var(--ivory)">{{ $readiness['reco_collaborative_at'] }} {{ __('orders') }}</b>
      @if ($readiness['completed_orders'] >= $readiness['reco_collaborative_at'])
        <span class="pill p-ok" style="margin-left:6px">{{ __('Active') }}</span>
      @else
        <span class="pill p-warn" style="margin-left:6px">{{ $readiness['reco_collaborative_at'] - $readiness['completed_orders'] }} {{ __('to go') }}</span>
      @endif
    </div>
  </div>
</div>

<div class="panelbox reveal">
  <h2>{{ __('Reorder Alerts') }}</h2>
  @if (empty($reorder_alerts))
    <p style="color:var(--muted);padding:14px 0">{{ __('No reorder alerts yet — real value once your own shops have enough sales history.') }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Product') }}</th><th>{{ __('Days of cover') }}</th><th>{{ __('Suggested reorder qty') }}</th></tr>
      @foreach ($reorder_alerts as $alert)
        <tr>
          <td>{{ $alert['name'] ?? '—' }}</td>
          <td>{{ $alert['detail']['days_of_cover'] ?? '—' }}</td>
          <td>{{ $alert['detail']['suggested_qty'] ?? '—' }}</td>
        </tr>
      @endforeach
    </table>
  @endif
</div>

<div class="panelbox reveal">
  <h2>{{ __('Intent Routing — Last 30 Days') }}</h2>
  @if ($intent_volume->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No chat intent data logged yet.') }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Intent') }}</th><th>{{ __('Volume') }}</th><th>{{ __('Avg. confidence') }}</th></tr>
      @foreach ($intent_volume as $row)
        <tr>
          <td>{{ ucfirst(str_replace('_', ' ', $row->intent)) }}</td>
          <td>{{ $row->n }}</td>
          <td>{{ number_format($row->conf * 100, 0) }}%</td>
        </tr>
      @endforeach
    </table>
  @endif
</div>
@endsection
