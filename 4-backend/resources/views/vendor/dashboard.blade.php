@extends('layouts.vendor')
@section('title', 'Dashboard')

@section('content')
<div class="topbar">
  <div>
    <h1>{{ __('Akwaaba,') }} {{ $profile->shop_name }}</h1>
    <div class="sub">{{ now()->format('l · j F Y') }} · {{ $profile->status === 'approved' ? __('Shop verified ✓') : ucfirst($profile->status) }}</div>
  </div>
  <div class="ava">
    <a href="{{ route('vendor.products.index') }}" class="btn btn-gold mini">+ {{ __('Add Product') }}</a>
    <div class="vava">{{ strtoupper(substr($profile->shop_name, 0, 2)) }}</div>
  </div>
</div>

<div class="kpis reveal">
  <div class="kpi">
    <label>{{ __('Sales Today') }}</label>
    <div class="v">@price($salesToday)</div>
    <div class="d @if($salesChangePct !== null && $salesChangePct >= 0) up @endif">
      @if ($salesChangePct !== null)
        {{ $salesChangePct >= 0 ? '▲' : '▼' }} {{ abs($salesChangePct) }}% {{ __('vs yesterday') }}
      @else
        {{ __('No sales yesterday to compare') }}
      @endif
    </div>
  </div>
  <div class="kpi">
    <label>{{ __('In Escrow (pending)') }}</label>
    <div class="v">@price($wallet->held_pesewas)</div>
    <div class="d" style="color:var(--muted)">{{ $escrowCountdown->count() }} {{ __('orders awaiting confirmation') }}</div>
  </div>
  <div class="kpi">
    <label>{{ __('Available Balance') }}</label>
    <div class="v">@price($wallet->available_pesewas)</div>
    <div class="d"><a href="{{ route('vendor.earnings') }}" style="color:var(--green)">{{ __('Withdraw to MoMo →') }}</a></div>
  </div>
  <div class="kpi">
    <label>{{ __('Shop Rating') }}</label>
    <div class="v">{{ $avgRating ? number_format($avgRating, 1) : '—' }} ★</div>
    <div class="d up">{{ $reviewCount }} {{ __('escrow-protected orders') }}</div>
  </div>
</div>

<div class="cols2">
  <div>
    <div class="panelbox reveal">
      <h2>{{ __('Orders Needing Action') }} <a href="{{ route('vendor.orders.index') }}">{{ __('All Orders →') }}</a></h2>
      @if ($actionOrders->isEmpty())
        <p style="color:var(--muted);padding:14px 0">{{ __('Nothing needs your attention right now.') }}</p>
      @else
        <table class="dt">
          @foreach ($actionOrders as $order)
            <tr>
              <td>#{{ $order->number }}</td>
              <td>{{ $order->items->first()->name ?? '—' }}@if($order->items->count() > 1) +{{ $order->items->count() - 1 }} {{ __('more') }}@endif</td>
              <td>{{ $order->address->city ?? '—' }}</td>
              <td class="price">@price($order->total_pesewas)</td>
              <td>
                <span class="pill @if($order->status === 'paid') p-new @else p-esc @endif">
                  {{ ['paid' => __('Paid · Pack'), 'packing' => __('Packing'), 'in_transit' => __('In Transit ✈'), 'delivered' => __('Delivered')][$order->status] ?? ucfirst($order->status) }}
                </span>
              </td>
              <td>
                @if ($order->status === 'paid')
                  <form method="POST" action="{{ route('vendor.orders.pickup', $order) }}">
                    @csrf
                    <input type="hidden" name="vehicle_type" value="motorbike">
                    <button type="submit" class="btn btn-gold mini">{{ __('Request Pickup 🏍') }}</button>
                  </form>
                @else
                  <a href="{{ route('vendor.orders.index') }}" class="btn btn-ghost mini">{{ __('View') }}</a>
                @endif
              </td>
            </tr>
          @endforeach
        </table>
      @endif
    </div>

    <div class="panelbox reveal">
      <h2>{{ __('Sales — Last 7 Days') }}</h2>
      <div class="bars" id="vbars"></div>
    </div>
  </div>

  <div>
    <div class="panelbox reveal">
      <h2>💳 {{ __('Payout Method') }}</h2>
      <form method="POST" action="{{ route('vendor.payout-method') }}">
        @csrf
        <div class="pmrow">
          @foreach (['mtn' => 'MTN MoMo', 'telecel' => 'Telecel Cash', 'at' => 'AT Money', 'bank' => 'Bank'] as $val => $label)
            <button type="submit" name="settlement_network" value="{{ $val }}" class="qbtn @if($profile->settlement_network === $val) on @endif">
              {{ $label }}{{ $profile->settlement_network === $val ? ' ✓' : '' }}
            </button>
          @endforeach
        </div>
      </form>
    </div>

    <div class="panelbox reveal">
      <h2>{{ __('Escrow Countdown') }}</h2>
      @forelse ($escrowCountdown as $order)
        <div class="act">
          <span class="dotc" style="background:var(--orange);box-shadow:0 0 8px var(--orange)"></span>
          <div>#{{ $order->number }} {{ __('auto-releases') }} <b style="color:var(--orange)">{{ $order->escrow_release_due_at->diffForHumans(null, true) }}</b> {{ __('unless buyer confirms or disputes.') }}</div>
        </div>
      @empty
        <p style="color:var(--muted);padding:8px 0">{{ __('No orders currently in the escrow window.') }}</p>
      @endforelse
    </div>

    <div class="panelbox reveal">
      <h2>{{ __('Chat Inbox') }} <a href="{{ route('chat.index') }}">{{ __('Open →') }}</a></h2>
      @forelse ($recentConversations as $conv)
        <div class="act">
          <div class="vava" style="width:34px;height:34px;font-size:11px">{{ strtoupper(substr($conv->customer->name ?? '?', 0, 2)) }}</div>
          <div><b>{{ $conv->customer->name ?? __('Customer') }}</b><br>
            <span style="color:var(--muted)">{{ \Illuminate\Support\Str::limit($conv->messages->first()->body ?? '', 60) }}</span>
          </div>
          <span class="t">{{ $conv->last_message_at?->diffForHumans(null, true) }}</span>
        </div>
      @empty
        <p style="color:var(--muted);padding:8px 0">{{ __('No messages yet.') }}</p>
      @endforelse
    </div>
  </div>
</div>

@push('scripts')
<script>
const d = @json($last7Days->map(fn($x) => [$x['label'], $x['total_pesewas'] / 100]));
const mx = Math.max(1, ...d.map(x => x[1]));
document.getElementById('vbars').innerHTML = d.map(x =>
  `<div class="bar" style="height:${x[1]/mx*100}%"><b>₵${x[1].toLocaleString()}</b><i>${x[0]}</i></div>`
).join('');
</script>
@endpush
@endsection
