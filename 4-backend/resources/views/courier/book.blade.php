@extends('layouts.app')
@section('title', 'Send a Delivery')

@section('content')
<div class="cou-hero reveal">
  <div class="eyebrow">{{ __('Okatakyie Delivery') }}</div>
  <h1>{{ __('Send Anything,') }}<br><span class="lux">{{ __('Anywhere in Ghana.') }}</span></h1>
</div>

<div class="cou-layout">
  <div class="bookbox reveal">
    <h2>{{ __('Book a Delivery') }}</h2>

    <label class="bl">{{ __('Pickup address') }}</label>
    <input class="bi" id="pickup_text" placeholder="{{ __('e.g. Adum, Kumasi') }}" required>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:6px">
      <input class="bi" type="number" step="0.0000001" id="pickup_lat" placeholder="{{ __('Latitude') }}" required>
      <input class="bi" type="number" step="0.0000001" id="pickup_lng" placeholder="{{ __('Longitude') }}" required>
    </div>

    <label class="bl">{{ __('Drop-off address') }}</label>
    <input class="bi" id="dropoff_text" placeholder="{{ __('e.g. Osu, Accra') }}" required>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:6px">
      <input class="bi" type="number" step="0.0000001" id="dropoff_lat" placeholder="{{ __('Latitude') }}" required>
      <input class="bi" type="number" step="0.0000001" id="dropoff_lng" placeholder="{{ __('Longitude') }}" required>
    </div>
    <p style="font-size:11.5px;color:var(--muted);margin:6px 0 4px">{{ __('Get coordinates from Google Maps: right-click the spot, tap the numbers to copy.') }}</p>

    <label class="bl">{{ __('Package size') }}</label>
    <div class="chips" id="sizeChips">
      <button type="button" class="chip on" data-size="envelope">📄 {{ __('Envelope') }}</button>
      <button type="button" class="chip" data-size="small">📦 {{ __('Small box') }}</button>
      <button type="button" class="chip" data-size="large">📦 {{ __('Large box') }}</button>
      <button type="button" class="chip" data-size="bulky">🛋 {{ __('Bulky') }}</button>
    </div>

    <label class="bl">{{ __('Get a quote, then choose your vehicle') }}</label>
    <button type="button" class="btn btn-ghost" style="width:100%;margin-bottom:10px" id="getQuote">{{ __('Get Quote') }}</button>
    <div id="vehOptions"></div>
    <div class="quote" id="quoteMsg"></div>

    <form id="bookForm" method="POST" action="{{ route('courier.store') }}" style="margin-top:14px">
      @csrf
      <input type="hidden" name="pickup_text" id="f_pickup_text">
      <input type="hidden" name="pickup_lat" id="f_pickup_lat">
      <input type="hidden" name="pickup_lng" id="f_pickup_lng">
      <input type="hidden" name="dropoff_text" id="f_dropoff_text">
      <input type="hidden" name="dropoff_lat" id="f_dropoff_lat">
      <input type="hidden" name="dropoff_lng" id="f_dropoff_lng">
      <input type="hidden" name="package_size" id="f_package_size" value="envelope">
      <input type="hidden" name="vehicle_type" id="f_vehicle_type">
      <button type="submit" class="btn btn-gold" style="width:100%" id="bookBtn" disabled>{{ __('Find a Rider') }}</button>
    </form>
  </div>

  <div class="reveal">
    <div class="panelbox" style="padding:20px">
      <p style="color:var(--muted);font-size:13.5px;line-height:1.8">
        {{ __('Every delivery is tracked from pickup to handover. The receiver gets a 4-digit code by SMS — only a correct code completes the delivery. Your rider is paid the moment it does.') }}
      </p>
    </div>
  </div>
</div>

@push('scripts')
<script>
const CSRF = @json(csrf_token());
let selectedSize = 'envelope';
let selectedVehicle = null;
let lastQuote = null;

document.querySelectorAll('#sizeChips .chip').forEach(function(chip) {
  chip.addEventListener('click', function() {
    document.querySelectorAll('#sizeChips .chip').forEach(function(c) { c.classList.remove('on'); });
    chip.classList.add('on');
    selectedSize = chip.dataset.size;
    document.getElementById('f_package_size').value = selectedSize;
  });
});

document.getElementById('getQuote').addEventListener('click', async function() {
  const fields = ['pickup_lat', 'pickup_lng', 'dropoff_lat', 'dropoff_lng'];
  const vals = {};
  for (const f of fields) {
    const v = document.getElementById(f).value;
    if (!v) { alert('{{ __('Fill in pickup and drop-off coordinates first.') }}'); return; }
    vals[f] = v;
  }

  const res = await fetch('{{ route('courier.quote') }}', {
    method: 'POST',
    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'},
    body: JSON.stringify({ ...vals, package_size: selectedSize })
  });
  const r = await res.json().catch(() => null);
  if (!r || !r.options) { document.getElementById('quoteMsg').innerHTML = '{{ __('Could not get a quote — try again.') }}'; return; }

  lastQuote = r;
  const labels = {motorbike: '🏍 {{ __('Motorbike') }}', pickup: '🛻 {{ __('Pickup') }}', truck: '🚚 {{ __('Truck') }}'};
  document.getElementById('vehOptions').innerHTML = r.options.map(function(o) {
    return '<div class="veh" data-vehicle="' + o.vehicle_type + '" style="cursor:pointer"><span>' +
      (labels[o.vehicle_type] || o.vehicle_type) + '</span><b class="price">GH₵ ' + (o.fee_pesewas/100).toFixed(2) + '</b></div>';
  }).join('');
  document.querySelectorAll('#vehOptions .veh').forEach(function(el) {
    el.addEventListener('click', function() {
      document.querySelectorAll('#vehOptions .veh').forEach(function(v) { v.classList.remove('v-on'); });
      el.classList.add('v-on');
      selectedVehicle = el.dataset.vehicle;
      document.getElementById('f_vehicle_type').value = selectedVehicle;
      document.getElementById('bookBtn').disabled = false;
    });
  });
  document.getElementById('quoteMsg').innerHTML = '{{ __('Road distance') }}: ' + r.road_km + ' km';
});

document.getElementById('bookForm').addEventListener('submit', function(e) {
  document.getElementById('f_pickup_text').value = document.getElementById('pickup_text').value;
  document.getElementById('f_pickup_lat').value = document.getElementById('pickup_lat').value;
  document.getElementById('f_pickup_lng').value = document.getElementById('pickup_lng').value;
  document.getElementById('f_dropoff_text').value = document.getElementById('dropoff_text').value;
  document.getElementById('f_dropoff_lat').value = document.getElementById('dropoff_lat').value;
  document.getElementById('f_dropoff_lng').value = document.getElementById('dropoff_lng').value;
});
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

.cursel{background:var(--nebula);border:1px solid rgba(107,155,232,.25);border-radius:999px;color:var(--ivory);font-family:var(--num);font-size:12px;font-weight:700;padding:10px 14px;outline:0;cursor:pointer;letter-spacing:.05em}
.cursel:hover{border-color:#D2A442;box-shadow:0 0 14px rgba(210,164,66,.4)}
.cursel option{background:var(--nebula);color:var(--ivory)}
@media(max-width:560px){.cursel{padding:9px 8px;font-size:11px}}
.fnd{font-family:var(--num);font-size:9.5px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#D2A442;border:1px solid rgba(210,164,66,.45);border-radius:999px;padding:3px 10px}
.wafab{position:fixed;bottom:24px;right:24px;z-index:90;width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#25D366;box-shadow:0 6px 22px rgba(37,211,102,.45);transition:.3s}
.wafab:hover{transform:scale(1.08);box-shadow:0 6px 30px rgba(37,211,102,.7)}
.wafab svg{width:30px;height:30px;fill:#fff}
.newb{font-family:var(--num);font-size:10px;font-weight:700;letter-spacing:.08em;color:var(--green);border:1px solid rgba(0,200,83,.45);background:rgba(0,200,83,.1);padding:4px 10px;border-radius:999px;text-transform:uppercase;white-space:nowrap}
.wafloat{position:fixed;right:20px;bottom:20px;z-index:90;width:56px;height:56px;border-radius:50%;background:#25D366;display:grid;place-items:center;box-shadow:0 6px 22px rgba(37,211,102,.5);transition:.3s;font-size:26px}
.wafloat:hover{transform:scale(1.08);box-shadow:0 8px 30px rgba(37,211,102,.7)}
.wafloat{border:0;cursor:pointer}
.wamenu{position:fixed;right:20px;bottom:86px;z-index:90;background:var(--nebula);border:1px solid rgba(37,211,102,.5);border-radius:16px;padding:12px;display:none;flex-direction:column;gap:6px;box-shadow:0 10px 34px rgba(0,0,0,.55),0 0 20px rgba(37,211,102,.25)}
.wamenu.on{display:flex}
.wamenu span{font-family:var(--num);font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted);padding:2px 6px 6px}
.wamenu a{font-size:13px;font-weight:600;color:var(--ivory);padding:10px 14px;border-radius:11px;background:var(--void);border:1px solid rgba(37,211,102,.3);transition:.25s}
.wamenu a:hover{border-color:#25D366;box-shadow:0 0 12px rgba(37,211,102,.45);color:#5cf09a}

.socialrow{display:flex;gap:10px;justify-content:center;margin-bottom:18px;flex-wrap:wrap}
.socialrow a{font-family:var(--num);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);border:1px solid rgba(107,155,232,.25);border-radius:999px;padding:8px 16px;transition:.3s}
.socialrow a:hover{color:#D2A442;border-color:#D2A442;box-shadow:0 0 14px rgba(210,164,66,.35)}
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

.lux{background:linear-gradient(100deg,var(--gold-soft),var(--gold) 55%,#FDF9CB);-webkit-background-clip:text;background-clip:text;color:transparent}
.cou-hero{display:grid;grid-template-columns:1.05fr .95fr;gap:40px;align-items:center;padding:48px 0 30px}
.cou-hero h1{font-family:var(--disp);font-weight:900;font-size:clamp(26px,4vw,44px);line-height:1.12;margin-bottom:16px}
.cou-hero p{color:var(--muted);max-width:460px}
.cou-map{position:relative;height:260px;border-radius:20px;overflow:hidden;border:1px solid rgba(41,121,255,.3);
background:repeating-linear-gradient(0deg,#0E1B3A 0 38px,#0B1730 38px 40px),repeating-linear-gradient(90deg,transparent 0 48px,#0B1730 48px 50px)}
.cou-map svg{position:absolute;inset:0;width:100%;height:100%}
.pin{position:absolute;font-size:22px;transform:translate(-50%,-50%);filter:drop-shadow(0 0 8px rgba(210,164,66,.8))}
.cou-layout{display:grid;grid-template-columns:1fr 1fr;gap:26px;padding-bottom:30px;align-items:start}
.bookbox{background:var(--nebula);border:1px solid rgba(210,164,66,.35);border-radius:20px;padding:28px;position:relative;overflow:hidden}
.bookbox::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
.bookbox h2{font-family:var(--disp);font-weight:700;font-size:20px;margin-bottom:18px}
.bl{font-family:var(--num);font-size:10.5px;letter-spacing:.22em;text-transform:uppercase;color:var(--muted);display:block;margin:14px 0 8px}
.bi{width:100%;background:var(--void);border:1px solid rgba(107,155,232,.25);border-radius:12px;color:var(--ivory);font-family:var(--body);font-size:14px;padding:13px 15px;outline:0;transition:.3s}
.bi:focus{border-color:var(--glow);box-shadow:0 0 14px rgba(107,155,232,.35)}
.chips{display:flex;gap:8px;flex-wrap:wrap}
.chip{font-family:var(--num);font-size:12px;font-weight:600;padding:9px 15px;border-radius:999px;background:var(--void);border:1px solid rgba(107,155,232,.25);color:var(--muted);cursor:pointer;transition:.3s}
.chip.on{color:#241a00;background:linear-gradient(135deg,var(--gold-soft),var(--gold));box-shadow:0 0 14px rgba(210,164,66,.5)}
.veh.v-dis{opacity:.32;pointer-events:none;filter:grayscale(.6)}
.veh{display:flex;align-items:center;gap:14px;padding:13px 15px;border:1px solid rgba(107,155,232,.2);border-radius:14px;margin-bottom:9px;cursor:pointer;transition:.3s}
.veh span{font-size:22px}
.veh small{display:block;font-size:11.5px;color:var(--muted)}
.veh .vp{margin-left:auto;font-size:15px}
.veh.v-on{border-color:var(--gold);box-shadow:0 0 16px rgba(210,164,66,.35);background:rgba(210,164,66,.06)}
.quote{font-size:13px;color:var(--muted);margin:12px 0 16px}
.quote b{color:var(--green)}
.panel2{background:var(--nebula);border:1px solid rgba(107,155,232,.18);border-radius:18px;padding:24px;margin-bottom:20px}
.hw{display:flex;gap:14px;padding:11px 0;border-bottom:1px solid rgba(107,155,232,.08);font-size:13.5px;color:var(--muted)}
.hw b{width:30px;height:30px;border-radius:50%;flex-shrink:0;display:grid;place-items:center;background:rgba(210,164,66,.15);border:1px solid rgba(210,164,66,.5);color:var(--gold);font-family:var(--num);font-size:12px}
.trk{display:flex;gap:8px;flex-wrap:wrap}
.stp{font-family:var(--num);font-size:10px;letter-spacing:.08em;text-transform:uppercase;padding:7px 12px;border-radius:999px;border:1px solid rgba(107,155,232,.25);color:var(--muted)}
.stp.done{color:var(--green);border-color:rgba(0,200,83,.5)}
.stp.on{color:var(--gold);border-color:var(--gold);box-shadow:0 0 12px rgba(210,164,66,.35)}
.radar{position:relative;width:110px;height:110px;margin:6px auto 16px;display:grid;place-items:center;font-size:26px}
.radar i{position:absolute;inset:0;border:2px solid rgba(210,164,66,.6);border-radius:50%;animation:rad 2s infinite}
.radar i:nth-child(2){animation-delay:.66s}.radar i:nth-child(3){animation-delay:1.33s}
@keyframes rad{from{transform:scale(.3);opacity:1}to{transform:scale(1.15);opacity:0}}
@media(max-width:1020px){.cou-hero,.cou-layout{grid-template-columns:1fr}}

</style>
@endpush
@endsection
