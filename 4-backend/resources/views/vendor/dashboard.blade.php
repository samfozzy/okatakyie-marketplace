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
            <span style="color:var(--muted)">{{ Str::limit($conv->messages->first()->body ?? '', 60) }}</span>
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

@push('styles')
<style>

:root{--void:#060D1F;--nebula:#0E1B3A;--nebula-2:#241543;--gold:#D2A442;--gold-soft:#F9E9A2;
--magenta:#E91E8C;--orange:#FF7A00;--green:#00C853;--blue:#2979FF;--glow:#6B9BE8;--ivory:#F7F3E9;--muted:#A79FC0;
--disp:'Unbounded',sans-serif;--body:'Manrope',sans-serif;--num:'Space Grotesk',monospace;
--spectrum:linear-gradient(90deg,var(--magenta),var(--orange),var(--green),var(--blue),var(--magenta))}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--void);color:var(--ivory);font-family:var(--body);line-height:1.6;overflow-x:hidden}
body::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:0;
background:radial-gradient(900px 500px at 85% -10%,rgba(107,155,232,.14),transparent 60%),
radial-gradient(700px 420px at -10% 40%,rgba(41,121,255,.10),transparent 60%),
radial-gradient(800px 600px at 60% 110%,rgba(210,164,66,.07),transparent 60%)}
main,header,footer{position:relative;z-index:1}

::selection{background:var(--gold);color:var(--void)}
::-webkit-scrollbar{width:10px}::-webkit-scrollbar-track{background:var(--void)}
::-webkit-scrollbar-thumb{background:linear-gradient(180deg,var(--gold),#7A5410);border-radius:8px;border:2px solid var(--void)}
::-webkit-scrollbar-thumb:hover{background:linear-gradient(180deg,var(--magenta),var(--orange),var(--green),var(--blue))}
a{color:inherit;text-decoration:none}
.wrap{max-width:1280px;margin:0 auto;padding:0 24px}
.hairline{height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
@keyframes spec{to{background-position:300% 0}}
.announce{background:#040A18;font-family:var(--num);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--gold-soft);text-align:center;padding:9px 16px}
.announce b{color:var(--ivory)}
header{position:sticky;top:0;z-index:50;background:rgba(6,13,31,.82);backdrop-filter:blur(14px);border-bottom:1px solid rgba(210,164,66,.15)}
.nav{display:flex;align-items:center;gap:28px;height:72px}
.logo{display:flex;align-items:center;gap:12px}
.logo-word{font-family:'Cinzel',serif;font-weight:800;font-size:19px;letter-spacing:.1em;background:linear-gradient(180deg,#FDF9CB 0%,#F9E9A2 28%,#D2A442 58%,#A47621 82%,#603C08 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.logo-word small{display:block;font-family:'Cinzel',serif;font-weight:600;font-size:9px;letter-spacing:.4em;color:#D2A442;-webkit-text-fill-color:#D2A442;text-transform:uppercase;margin-top:2px}
.menu{display:flex;gap:26px;font-size:14px;font-weight:600;color:var(--muted)}
.menu a{position:relative;padding:6px 0;transition:color .25s}
.menu a:hover{color:var(--ivory)}
.menu a::after{content:"";position:absolute;left:0;bottom:0;width:0;height:2px;background:var(--spectrum);transition:width .3s}
.menu a:hover::after{width:100%}
.icons{display:flex;gap:8px;margin-left:auto}
.icon-btn{position:relative;width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:var(--nebula);border:1px solid rgba(107,155,232,.18);cursor:pointer;transition:.3s;color:var(--ivory)}
.icon-btn:hover{border-color:var(--gold);box-shadow:0 0 16px rgba(210,164,66,.45)}
.badge{position:absolute;top:-5px;right:-5px;background:var(--magenta);font-family:var(--num);font-size:10px;font-weight:700;min-width:17px;height:17px;border-radius:9px;display:grid;place-items:center;box-shadow:0 0 10px rgba(233,30,140,.7)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;font-family:var(--num);font-weight:700;font-size:13px;letter-spacing:.12em;text-transform:uppercase;padding:15px 30px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:.3s}
.btn-gold{background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00}
.btn-gold:hover{box-shadow:0 0 26px rgba(210,164,66,.75),0 0 60px rgba(210,164,66,.3);transform:translateY(-2px)}
.btn-ghost{background:transparent;color:var(--ivory);border-color:rgba(107,155,232,.4)}
.btn-ghost:hover{border-color:var(--glow);box-shadow:0 0 22px rgba(107,155,232,.5)}
.eyebrow{font-family:var(--num);font-size:12px;letter-spacing:.36em;text-transform:uppercase;color:var(--gold);margin-bottom:14px}
.crumbs{font-family:var(--num);font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding:22px 0 0}
.crumbs a:hover{color:var(--gold)}
.price{font-family:var(--num);font-weight:700;color:var(--gold)}
.stars{color:var(--orange);letter-spacing:1.5px}
.tag{font-family:var(--num);font-size:10.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:5px 11px;border-radius:999px}
.tag-hot{background:var(--magenta);box-shadow:0 0 14px rgba(233,30,140,.7)}
.tag-esc{background:rgba(0,200,83,.18);color:var(--green);border:1px solid rgba(0,200,83,.5)}
.card{position:relative;background:var(--nebula);border-radius:18px;overflow:hidden;border:1px solid rgba(107,155,232,.14);transition:transform .35s,box-shadow .35s}
.card::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite;z-index:2}
.card:hover{transform:translateY(-5px);box-shadow:0 14px 40px rgba(0,0,0,.5),0 0 24px rgba(107,155,232,.28)}
.thumb{height:190px;display:grid;place-items:center;position:relative}
.thumb svg{width:70px;height:70px;filter:drop-shadow(0 0 14px rgba(210,164,66,.5))}
.cbody{padding:16px 18px 20px}
.cbody .vendor{font-family:var(--num);font-size:10.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.cbody h3{font-size:15px;font-weight:700;margin:6px 0 10px;line-height:1.35}
footer{background:#040A18;padding:40px 0 26px;margin-top:60px}
.copy{color:#5e5680;font-family:var(--num);font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;text-align:center}
.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s,transform .7s}
.reveal.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
@media(max-width:1020px){.menu{display:none}}
.shell{display:grid;grid-template-columns:250px 1fr;min-height:100vh;position:relative;z-index:1}
.side{background:#040A18;border-right:1px solid rgba(210,164,66,.18);padding:22px 16px;position:sticky;top:0;height:100vh;display:flex;flex-direction:column;gap:4px}
.side .brand{display:flex;align-items:center;gap:10px;padding:4px 8px 18px;border-bottom:1px solid rgba(107,155,232,.12);margin-bottom:14px}
.side .brand b{font-family:'Cinzel',serif;font-weight:800;font-size:13px;letter-spacing:.1em;background:linear-gradient(180deg,#FDF9CB 0%,#F9E9A2 28%,#D2A442 58%,#A47621 82%,#603C08 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.side .brand small{display:block;font-family:'Cinzel',serif;font-weight:600;font-size:8.5px;letter-spacing:.3em;color:#D2A442;-webkit-text-fill-color:#D2A442;text-transform:uppercase;margin-top:2px}
.sn{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:12px;color:var(--muted);font-size:13.5px;font-weight:600;transition:.25s;border:1px solid transparent}
.sn:hover{color:var(--ivory);background:rgba(107,155,232,.08)}
.sn.on{color:var(--gold);background:rgba(210,164,66,.1);border-color:rgba(210,164,66,.35);box-shadow:0 0 14px rgba(210,164,66,.2)}
.sn .n{margin-left:auto;background:var(--magenta);font-family:var(--num);font-size:10px;font-weight:700;min-width:18px;height:18px;border-radius:9px;display:grid;place-items:center;box-shadow:0 0 10px rgba(233,30,140,.6)}
.main{padding:0 30px 50px}
.topbar{display:flex;align-items:center;gap:18px;padding:20px 0;border-bottom:1px solid rgba(107,155,232,.12);margin-bottom:26px}
.topbar h1{font-family:var(--disp);font-weight:700;font-size:20px}
.topbar .sub{font-family:var(--num);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted)}
.ava{margin-left:auto;display:flex;align-items:center;gap:12px}
.ava .vava{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00;font-family:var(--num);font-weight:700;display:grid;place-items:center}
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:26px}
.kpi{background:var(--nebula);border:1px solid rgba(107,155,232,.16);border-radius:16px;padding:20px;position:relative;overflow:hidden;transition:.3s}
.kpi::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
.kpi:hover{box-shadow:0 0 20px rgba(107,155,232,.25)}
.kpi label{font-family:var(--num);font-size:10.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted)}
.kpi .v{font-family:var(--num);font-weight:700;font-size:26px;color:var(--gold);margin:6px 0 2px}
.kpi .d{font-size:12px}.up{color:var(--green)}.dn{color:var(--magenta)}
.panelbox{background:var(--nebula);border:1px solid rgba(107,155,232,.16);border-radius:18px;padding:22px;margin-bottom:22px}
.panelbox h2{font-family:var(--num);font-size:12px;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);margin-bottom:16px;display:flex;align-items:center;gap:10px}
.panelbox h2 a{margin-left:auto;font-size:11px;color:var(--glow);letter-spacing:.1em}
table.dt{width:100%;border-collapse:collapse;font-size:13.5px}
.dt th{font-family:var(--num);font-size:10.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);text-align:left;padding:10px 12px;border-bottom:1px solid rgba(107,155,232,.15)}
.dt td{padding:13px 12px;border-bottom:1px solid rgba(107,155,232,.08)}
.dt tr:hover td{background:rgba(107,155,232,.04)}
.pill{font-family:var(--num);font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:5px 12px;border-radius:999px}
.p-esc{background:rgba(255,122,0,.14);color:var(--orange);border:1px solid rgba(255,122,0,.4)}
.p-ok{background:rgba(0,200,83,.14);color:var(--green);border:1px solid rgba(0,200,83,.4)}
.p-new{background:rgba(41,121,255,.14);color:var(--blue);border:1px solid rgba(41,121,255,.4)}
.p-warn{background:rgba(233,30,140,.14);color:var(--magenta);border:1px solid rgba(233,30,140,.4)}
.mini{display:inline-flex;padding:8px 16px;font-size:11px}
.cols2{display:grid;grid-template-columns:1.25fr .75fr;gap:22px;align-items:start}
.bars{display:flex;align-items:flex-end;gap:10px;height:170px;padding-top:8px}
.bar{flex:1;background:linear-gradient(180deg,var(--gold-soft),var(--gold) 60%,#7A5410);border-radius:8px 8px 3px 3px;position:relative;min-height:8px;transition:.3s}
.bar:hover{box-shadow:0 0 16px rgba(210,164,66,.6)}
.bar i{position:absolute;bottom:-22px;left:50%;transform:translateX(-50%);font-family:var(--num);font-size:10px;color:var(--muted);font-style:normal}
.bar b{position:absolute;top:-20px;left:50%;transform:translateX(-50%);font-family:var(--num);font-size:10px;color:var(--gold-soft);opacity:0;transition:.25s}
.bar:hover b{opacity:1}
.act{display:flex;gap:12px;padding:11px 0;border-bottom:1px solid rgba(107,155,232,.08);font-size:13px}
.act .t{font-family:var(--num);font-size:10.5px;color:var(--muted);white-space:nowrap;padding-top:2px}
.dotc{width:8px;height:8px;border-radius:50%;margin-top:6px;flex-shrink:0}
@media(max-width:1080px){.kpis{grid-template-columns:repeat(2,1fr)}.cols2{grid-template-columns:1fr}}
@media(max-width:860px){.shell{grid-template-columns:1fr}.side{position:static;height:auto;flex-direction:row;flex-wrap:wrap;border-right:0;border-bottom:1px solid rgba(210,164,66,.18)}.side .brand{border:0;margin:0;padding:4px 8px}.main{padding:0 16px 40px}}

</style>
@endpush
@endsection
