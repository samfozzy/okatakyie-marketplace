<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rider Panel — Okatakyie</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;500;700;900&family=Manrope:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{--void:#060D1F;--nebula:#0E1B3A;--gold:#D2A442;--gold-soft:#F9E9A2;--magenta:#E91E8C;--orange:#FF7A00;
--green:#00C853;--blue:#2979FF;--glow:#6B9BE8;--ivory:#F7F3E9;--muted:#A79FC0;
--disp:'Unbounded',sans-serif;--body:'Manrope',sans-serif;--num:'Space Grotesk',monospace}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--void);color:var(--ivory);font-family:var(--body);line-height:1.6}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;font-family:var(--num);font-weight:700;
font-size:13px;letter-spacing:.12em;text-transform:uppercase;padding:12px 22px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:.3s}
.btn-gold{background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00}
.btn-gold:hover{box-shadow:0 0 26px rgba(210,164,66,.75)}
.btn-ghost{background:transparent;border-color:rgba(255,255,255,.2);color:var(--ivory)}
.flash{background:rgba(0,200,83,.12);border:1px solid rgba(0,200,83,.4);color:var(--green);border-radius:12px;padding:12px 18px;margin-bottom:18px;font-size:14px}
.errbox{background:rgba(233,30,140,.12);border:1px solid rgba(233,30,140,.4);color:var(--magenta);border-radius:12px;padding:12px 18px;margin-bottom:18px;font-size:14px}
</style>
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

.switch{display:flex;align-items:center;gap:10px;cursor:pointer}
.switch input{display:none}
.sl{width:52px;height:28px;border-radius:999px;background:var(--nebula);border:1px solid rgba(107,155,232,.35);position:relative;transition:.3s}
.sl::after{content:"";position:absolute;top:3px;left:4px;width:20px;height:20px;border-radius:50%;background:var(--muted);transition:.3s}
.switch input:checked+.sl{background:rgba(0,200,83,.25);border-color:var(--green);box-shadow:0 0 16px rgba(0,200,83,.5)}
.switch input:checked+.sl::after{left:26px;background:var(--green)}
.switch b{font-family:var(--num);font-size:11px;letter-spacing:.2em;color:var(--green)}
.pulse{width:9px;height:9px;border-radius:50%;background:var(--green);box-shadow:0 0 0 rgba(0,200,83,.7);animation:pu 1.6s infinite}
@keyframes pu{70%{box-shadow:0 0 0 12px rgba(0,200,83,0)}100%{box-shadow:0 0 0 0 rgba(0,200,83,0)}}
.job{border:1px solid rgba(210,164,66,.35);border-radius:16px;padding:18px;margin-bottom:14px;background:rgba(210,164,66,.05);animation:jin .5s}
@keyframes jin{from{opacity:0;transform:translateY(10px)}}
.jrow{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.jmeta{font-size:13px;color:var(--muted);margin-bottom:4px}
.jbtns{display:flex;gap:10px;margin-top:12px}
.map{position:relative;height:190px;border-radius:14px;overflow:hidden;border:1px solid rgba(41,121,255,.3);
background:repeating-linear-gradient(0deg,#0E1B3A 0 34px,#0B1730 34px 36px),repeating-linear-gradient(90deg,transparent 0 44px,#0B1730 44px 46px)}
.map svg{position:absolute;inset:0;width:100%;height:100%}
.pin{position:absolute;font-size:20px;transform:translate(-50%,-50%);filter:drop-shadow(0 0 8px rgba(210,164,66,.8))}
.pin.me{animation:pu 1.6s infinite;border-radius:50%}
.stepper{display:flex;gap:8px;margin-top:14px;flex-wrap:wrap}
.stp{font-family:var(--num);font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;padding:7px 13px;border-radius:999px;border:1px solid rgba(107,155,232,.25);color:var(--muted)}
.stp.done{color:var(--green);border-color:rgba(0,200,83,.5)}
.stp.on{color:var(--gold);border-color:var(--gold);box-shadow:0 0 12px rgba(210,164,66,.35)}
.otpn{width:46px;height:52px;text-align:center;font-family:var(--num);font-size:20px;font-weight:700;background:var(--void);border:1px solid rgba(210,164,66,.45);border-radius:12px;color:var(--gold);outline:0}
.otpn:focus{box-shadow:0 0 14px rgba(210,164,66,.5)}
#otp{display:none}

</style>
</head>
<body><div class="shell">
<aside class="side">
  <div class="brand"><img src="{{ asset('images/crest.png') }}" alt="crest" style="height:34px;width:auto"><span><b>OKATAKYIE</b><small>Rider Panel</small></span></div>
  <a class="sn on" href="{{ route('rider.dashboard') }}">🏍 {{ __('Jobs') }}</a>
</aside>
<div class="main">
  @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
  @if ($errors->any())
    <div class="flash" style="background:rgba(233,30,140,.12);border-color:rgba(233,30,140,.4);color:var(--magenta)">
      @foreach ($errors->all() as $error){{ $error }}<br>@endforeach
    </div>
  @endif

  <div class="topbar">
    <div>
      <h1>{{ $profile->user->name ?? __('Rider') }}</h1>
      <div class="sub">{{ ucfirst($profile->vehicle_type) }} · {{ $profile->vehicle_registration }} ·
        {{ $profile->status === 'approved' ? __('Verified ✓') : ucfirst($profile->status) }}
        @if ($profile->rating > 0) · ★ {{ number_format($profile->rating, 1) }} @endif
      </div>
    </div>
    <div class="ava">
      <label class="switch"><input type="checkbox" id="online" @checked($profile->is_online)><span class="sl"></span><b id="olbl">{{ $profile->is_online ? __('ONLINE') : __('OFFLINE') }}</b></label>
      <div class="vava">{{ strtoupper(substr($profile->user->name ?? '??', 0, 2)) }}</div>
    </div>
  </div>

  <div class="kpis reveal" style="grid-template-columns:repeat(3,1fr)">
    <div class="kpi"><label>{{ __('Earnings Today') }}</label><div class="v">@price($todayEarnings)</div><div class="d up">{{ $todayDeliveries->count() }} {{ __('deliveries · your 80%') }}</div></div>
    <div class="kpi"><label>{{ __('This Week') }}</label><div class="v">@price($weekTotal)</div>
      <div class="d @if($weekChangePct !== null && $weekChangePct >= 0) up @endif">
        @if ($weekChangePct !== null){{ $weekChangePct >= 0 ? '▲' : '▼' }} {{ abs($weekChangePct) }}% {{ __('vs last week') }}@else {{ __('No data for last week yet') }}@endif
      </div>
    </div>
    <div class="kpi"><label>{{ __('Wallet Balance') }}</label><div class="v">@price($wallet->available_pesewas)</div><div class="d" style="color:var(--muted)">{{ __('Payouts via Hubtel') }}</div></div>
  </div>

  <div class="cols2">
    <div>
      <div class="panelbox reveal" id="feedbox" @if($activeDelivery) style="display:none" @endif>
        <h2>{{ __('Job Feed — Near You') }} <span class="pulse"></span></h2>
        <div id="jobsList"><p style="color:var(--muted);padding:14px 0">{{ __('Go online to see nearby jobs.') }}</p></div>
      </div>

      <div class="panelbox reveal" id="tripbox" @if(!$activeDelivery) style="display:none" @endif data-delivery-id="{{ $activeDelivery->id ?? '' }}" data-status="{{ $activeDelivery->status ?? '' }}">
        @if ($activeDelivery)
          <h2>{{ __('Active Trip — #') }}{{ $activeDelivery->number }}</h2>
          <div class="stepper">
            <div class="stp done">✓ {{ __('Accepted') }}</div>
            <div class="stp @if($activeDelivery->status === 'in_transit') done @else on @endif">
              {{ $activeDelivery->status === 'in_transit' ? '✓ ' : '' }}{{ __('Pickup photo') }}
            </div>
            <div class="stp @if($activeDelivery->status === 'in_transit') on @endif">{{ __('In transit') }}</div>
            <div class="stp">{{ __('OTP handover') }}</div>
          </div>
          <p style="margin-top:14px;color:var(--muted);font-size:13.5px">📍 {{ $activeDelivery->pickup_text }} → {{ $activeDelivery->dropoff_text }}</p>

          @if ($activeDelivery->status === 'assigned')
            <form id="pickupForm" style="margin-top:16px" enctype="multipart/form-data">
              <label class="al">{{ __('Photo of the picked-up package') }}</label>
              <input class="ai" type="file" name="photo" accept="image/*" capture="environment" required>
              <button type="submit" class="btn btn-gold mini" style="margin-top:10px">{{ __('Confirm Pickup') }}</button>
            </form>
          @elseif ($activeDelivery->status === 'in_transit')
            <div style="margin-top:16px;padding:16px;background:var(--void);border:1px solid rgba(210,164,66,.4);border-radius:14px">
              <div style="font-family:var(--num);font-size:10.5px;letter-spacing:.18em;text-transform:uppercase;color:#D2A442;margin-bottom:10px">🔐 {{ __("Handover — enter customer's 4-digit code") }}</div>
              <form id="otpForm" style="display:flex;gap:10px">
                <input name="otp" maxlength="4" inputmode="numeric" placeholder="• • • •" required style="flex:1;background:var(--nebula);border:1px solid rgba(107,155,232,.3);border-radius:11px;color:var(--ivory);font-family:var(--num);font-size:20px;letter-spacing:.5em;text-align:center;padding:12px;outline:0">
                <button type="submit" class="btn btn-gold" style="padding:12px 20px">{{ __('Complete') }} ✓</button>
              </form>
              <div style="font-size:11.5px;color:var(--muted);margin-top:10px">{{ __('The code is SMSed to the receiver by Okatakyie — a correct code completes the delivery, pays your 80% instantly, and starts the escrow window.') }}</div>
            </div>
          @endif
          <div id="tripMsg" style="margin-top:14px;font-size:14px"></div>
        @endif
      </div>
    </div>

    <div>
      <div class="panelbox reveal">
        <h2>{{ __("Today's Trips") }}</h2>
        @forelse ($todayDeliveries as $trip)
          <div class="act"><span class="t">{{ $trip->delivered_at->format('H:i') }}</span>
            <div>{{ $trip->pickup_text }} → {{ $trip->dropoff_text }} · <b class="price">@price(app(\App\Services\Delivery\PricingService::class)->riderCut($trip->fee_pesewas))</b> <span class="pill p-ok" style="font-size:9px">{{ __('OTP ✓') }}</span></div>
          </div>
        @empty
          <p style="color:var(--muted);padding:10px 0">{{ __('No trips yet today.') }}</p>
        @endforelse
      </div>
      <div class="panelbox reveal">
        <h2>{{ __('Wallet') }}</h2>
        <form method="POST" action="{{ route('rider.withdraw') }}" style="display:flex;gap:8px">
          @csrf
          <input type="number" name="amount_cedis" min="20" step="0.01" placeholder="{{ __('GH₵ min 20') }}" required
            style="flex:1;background:var(--void);border:1px solid rgba(255,255,255,.15);border-radius:8px;padding:10px 12px;color:var(--ivory)">
          <button type="submit" class="btn btn-gold mini">{{ __('Withdraw Now') }}</button>
        </form>
      </div>
      <div class="panelbox reveal">
        <h2>{{ __('How pay works') }}</h2>
        <div style="font-size:13px;color:var(--muted);line-height:1.9">{{ __('Every delivery fee splits automatically') }}: {{ __('You keep') }} <b style="color:var(--green)">80%</b> · {{ __('Platform') }} <b style="color:var(--ivory)">20%</b>. {{ __('Minimum fare protected on every job.') }}</div>
      </div>
    </div>
  </div>
</div>
</div>

@php($csrf = csrf_token())
<script>
const CSRF = @json($csrf);
const onlineToggle = document.getElementById('online');
const olbl = document.getElementById('olbl');
let jobsPollTimer = null, locationTimer = null;

async function api(url, options = {}) {
  options.headers = Object.assign({'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'}, options.headers || {});
  const res = await fetch(url, options);
  return res.json().catch(() => ({}));
}

onlineToggle.addEventListener('change', async function() {
  const r = await api('{{ route('rider.online') }}', { method: 'POST' });
  olbl.textContent = r.online ? '{{ __('ONLINE') }}' : '{{ __('OFFLINE') }}';
  if (r.online) { startLocationUpdates(); pollJobs(); }
  else { clearInterval(jobsPollTimer); clearInterval(locationTimer); document.getElementById('jobsList').innerHTML = '<p style="color:var(--muted);padding:14px 0">{{ __('Go online to see nearby jobs.') }}</p>'; }
});

function startLocationUpdates() {
  if (!navigator.geolocation) return;
  const send = () => navigator.geolocation.getCurrentPosition(function(pos) {
    api('{{ route('rider.location') }}', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({latitude: pos.coords.latitude, longitude: pos.coords.longitude})
    });
  });
  send();
  locationTimer = setInterval(send, 20000);
}

async function pollJobs() {
  if (document.getElementById('tripbox').dataset.deliveryId) return; // don't fetch feed mid-trip
  const jobs = await api('{{ route('rider.jobs') }}');
  const list = document.getElementById('jobsList');
  if (!Array.isArray(jobs) || jobs.length === 0) {
    list.innerHTML = '<p style="color:var(--muted);padding:14px 0">{{ __('No jobs nearby right now.') }}</p>';
    return;
  }
  list.innerHTML = jobs.map(function(j) {
    return '<div class="job">' +
      '<div class="jrow"><b>' + (j.kind === 'marketplace' ? '{{ __('Marketplace pickup') }}' : '{{ __('Courier job') }}') + '</b><span class="price" style="font-size:18px">GH₵ ' + (j.fee/100).toFixed(2) + '</span></div>' +
      '<div class="jmeta">📍 ' + j.pickup + ' → ' + j.dropoff + '</div>' +
      '<div class="jmeta" style="color:var(--gold-soft)">{{ __('Your cut') }}: GH₵ ' + (j.rider_cut/100).toFixed(2) + '</div>' +
      '<div class="jbtns"><button class="btn btn-gold mini" onclick="acceptJob(' + j.id + ')">{{ __('Accept') }}</button></div>' +
    '</div>';
  }).join('');
  jobsPollTimer = setTimeout(pollJobs, 12000);
}

async function acceptJob(id) {
  const r = await api('/rider/jobs/' + id + '/accept', { method: 'POST' });
  if (r.error) { alert(r.error); pollJobs(); return; }
  location.reload(); // simplest, most reliable way to move into the active-trip view with real data
}

document.getElementById('pickupForm')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const id = document.getElementById('tripbox').dataset.deliveryId;
  const fd = new FormData(this);
  const res = await fetch('/rider/jobs/' + id + '/pickup', { method: 'POST', headers: {'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'}, body: fd });
  const r = await res.json().catch(() => ({}));
  if (r.error) { document.getElementById('tripMsg').innerHTML = '<span style="color:var(--magenta)">' + r.error + '</span>'; return; }
  location.reload();
});

document.getElementById('otpForm')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const id = document.getElementById('tripbox').dataset.deliveryId;
  const otp = new FormData(this).get('otp');
  const r = await api('/rider/jobs/' + id + '/complete', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({otp: otp}) });
  if (r.error) { document.getElementById('tripMsg').innerHTML = '<span style="color:var(--magenta)">' + r.error + '</span>'; return; }
  document.getElementById('tripMsg').innerHTML = '<span style="color:var(--green)">✓ {{ __('Delivered!') }} ' + (r.earned || '') + '</span>';
  setTimeout(() => location.reload(), 1500);
});

@if($profile->is_online)
startLocationUpdates();
pollJobs();
@endif

/* Scroll-reveal trigger - see layouts/app.blade.php for the full
   explanation. This page is standalone (no shared layout), so it needs its
   own copy rather than inheriting the layout-level fix. */
(function () {
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), {threshold: .12});
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
})();
</script>
</body>
</html>
