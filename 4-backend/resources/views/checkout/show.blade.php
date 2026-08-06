@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="crumbs"><a href="{{ route('home') }}">{{ __('Home') }}</a> / <a href="{{ route('cart.index') }}">{{ __('Cart') }}</a> / <span style="color:var(--ivory)">{{ __('Checkout') }}</span></div>
<div class="steps reveal"><span class="st on">1 · {{ __('Cart') }}</span><i></i><span class="st on">2 · {{ __('Delivery & Payment') }}</span></div>

@if ($errors->any())
  <div class="flash" style="background:rgba(233,30,140,.12);border-color:rgba(233,30,140,.4);color:var(--magenta)">
    @foreach ($errors->all() as $error){{ $error }}<br>@endforeach
  </div>
@endif

<form method="POST" action="{{ route('checkout.store') }}">
@csrf
<div class="cart-layout">
<div>
  {{-- address --}}
  <div class="vgroup reveal">
    <div class="vhead"><b>📍 {{ __('Delivery address') }}</b></div>
    @forelse ($addresses as $address)
      <label class="pay @if($loop->first) on @endif" style="display:flex;gap:10px;align-items:flex-start;margin-top:8px">
        <input type="radio" name="address_id" value="{{ $address->id }}" @if($loop->first) checked @endif>
        <span>
          <b>{{ $address->recipient_name }}</b> · {{ $address->line1 }}, {{ $address->city }}, {{ $address->region }}<br>
          <span style="color:var(--muted)">{{ $address->recipient_phone }}
            @if ($address->latitude)· <span style="color:var(--green)">{{ __('GPS pinned') }} ✓</span>@endif
          </span>
        </span>
      </label>
    @empty
      <p style="color:var(--muted);padding:8px 6px">{{ __('No saved address yet.') }} <a href="{{ route('account.dashboard') }}" style="color:var(--glow)">{{ __('Add one from your account') }}</a>.</p>
    @endforelse
  </div>

  {{-- per-vendor delivery --}}
  @foreach ($vendorQuotes as $vendorId => $quote)
    <div class="vgroup reveal">
      <div class="vhead"><div class="vava">{{ strtoupper(substr($quote['vendor']->shop_name, 0, 2)) }}</div><b>{{ $quote['vendor']->shop_name }}</b></div>
      @foreach ($quote['items'] as $item)
        <p style="font-size:14px;color:var(--muted);padding:2px 6px">{{ $item->product->name }} × {{ $item->qty }}</p>
      @endforeach
      <div class="dsel">
        <label>{{ __('Delivery for this vendor') }}</label>
        <select name="vehicle[{{ $vendorId }}]">
          @forelse ($quote['options'] as $vehicle => $fee)
            <option value="{{ $vehicle }}">
              {{ ucfirst($vehicle) }} —
              {{ $fee !== null ? app(\App\Services\Commerce\CurrencyService::class)->display($fee, session('currency', 'GHS')) : __('quote unavailable — add a pinned address') }}
            </option>
          @empty
            <option value="motorbike">{{ __('Standard delivery') }}</option>
          @endforelse
        </select>
      </div>
      @if ($quote['road_km'] === null)
        <p style="font-size:12px;color:var(--muted);padding:4px 6px">{{ __('Pin your address on the map for an accurate delivery quote.') }}</p>
      @endif
    </div>
  @endforeach
</div>

{{-- summary --}}
<aside class="summary reveal">
  <h2>{{ __('Order Summary') }}</h2>
  <div class="srow"><span>{{ __('Items') }}</span><span class="price">@price($subtotal_pesewas)</span></div>
  <div class="srow"><span style="color:var(--muted)">{{ __('Delivery is quoted per vendor above') }}</span></div>
  <div class="esc-note">🛡 {{ __('Held in escrow — vendors are paid only when you confirm receipt (or automatically after 3 days).') }}</div>

  <h4 style="font-family:var(--num);font-size:11px;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);margin:20px 0 12px">{{ __('Pay with Hubtel') }}</h4>
  <p style="font-size:13px;color:var(--muted)">{{ __('You will choose MTN MoMo, Telecel Cash, AT Money, Card, or GhQR on the next screen.') }}</p>

  <button type="submit" class="btn btn-gold" style="width:100%;margin-top:18px" @if($addresses->isEmpty()) disabled @endif>{{ __('Place Order & Pay Securely') }}</button>
  <p style="font-size:11.5px;color:var(--muted);text-align:center;margin-top:12px">{{ __('By paying you accept the') }} <a href="{{ route('security.policy') }}" style="color:var(--glow)">{{ __('Terms & Escrow Policy') }}</a>.</p>
</aside>
</div>
</form>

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

.steps{display:flex;align-items:center;gap:12px;padding:28px 0 10px;flex-wrap:wrap}
.st{font-family:var(--num);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);padding:8px 16px;border-radius:999px;border:1px solid rgba(107,155,232,.2)}
.st.on{color:var(--gold);border-color:rgba(210,164,66,.5);box-shadow:0 0 12px rgba(210,164,66,.25)}
.steps i{flex:0 0 26px;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
.cart-layout{display:grid;grid-template-columns:1.35fr .85fr;gap:30px;padding-top:22px;align-items:start}
.vgroup{background:var(--nebula);border:1px solid rgba(107,155,232,.16);border-radius:18px;padding:20px;margin-bottom:20px;position:relative;overflow:hidden}
.vgroup::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
.vhead{display:flex;align-items:center;gap:12px;padding-bottom:14px;border-bottom:1px solid rgba(107,155,232,.12);margin-bottom:14px}
.vava{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00;font-family:var(--num);font-weight:700;font-size:13px;display:grid;place-items:center}
.item{display:flex;gap:16px;padding:8px 0 16px;position:relative}
.ithumb{width:92px;height:92px;border-radius:14px;display:grid;place-items:center;flex-shrink:0;border:1px solid rgba(107,155,232,.2)}
.ibody{flex:1}
.ibody h3{font-size:14.5px;font-weight:700;line-height:1.35}
.ivar{font-size:12px;color:var(--muted)}
.irow{display:flex;align-items:center;justify-content:space-between;margin-top:10px}
.qty{display:flex;align-items:center;gap:2px;background:var(--void);border:1px solid rgba(107,155,232,.25);border-radius:999px;padding:3px}
.qty button{width:30px;height:30px;border-radius:50%;background:none;border:0;color:var(--gold);font-size:16px;cursor:pointer}
.qty span{font-family:var(--num);font-weight:700;min-width:24px;text-align:center;font-size:13px}
.del{position:absolute;top:6px;right:0;background:none;border:0;color:var(--muted);cursor:pointer;font-size:14px;transition:.25s}
.del:hover{color:var(--magenta);text-shadow:0 0 10px rgba(233,30,140,.8)}
.dsel label{font-family:var(--num);font-size:10.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--blue);display:block;margin-bottom:8px}
.dsel select{width:100%;background:var(--void);border:1px solid rgba(41,121,255,.35);border-radius:12px;color:var(--ivory);font-family:var(--body);font-size:13.5px;padding:12px 14px;outline:0;cursor:pointer}
.dsel select:focus{border-color:var(--blue);box-shadow:0 0 14px rgba(41,121,255,.35)}
.summary{background:var(--nebula);border:1px solid rgba(210,164,66,.35);border-radius:20px;padding:26px;position:sticky;top:96px}
.summary h2{font-family:var(--disp);font-weight:700;font-size:19px;margin-bottom:18px}
.srow{display:flex;justify-content:space-between;font-size:14px;color:var(--muted);padding:7px 0}
.stot{display:flex;justify-content:space-between;align-items:baseline;border-top:1px solid rgba(107,155,232,.18);margin-top:12px;padding-top:14px;font-weight:700}
.esc-note{margin-top:14px;font-size:12.5px;color:var(--green);background:rgba(0,200,83,.1);border:1px solid rgba(0,200,83,.35);border-radius:12px;padding:12px 14px}
.pay{display:grid;grid-template-columns:auto auto 1fr;align-items:center;column-gap:12px;padding:12px 14px;border:1px solid rgba(107,155,232,.2);border-radius:14px;margin-bottom:9px;cursor:pointer;transition:.3s}
.pay b{font-size:13.5px}
.pay span{grid-column:3;font-size:11.5px;color:var(--muted);text-align:right}
.pay input{display:none}
.pay i{width:18px;height:18px;border-radius:50%;border:2px solid rgba(107,155,232,.5);transition:.25s}
.pay input:checked+i{border-color:var(--gold);background:radial-gradient(circle,var(--gold) 42%,transparent 46%);box-shadow:0 0 10px rgba(210,164,66,.7)}
.pay:has(input:checked){border-color:var(--gold);box-shadow:0 0 14px rgba(210,164,66,.3)}
.veil{position:fixed;inset:0;background:rgba(7,4,16,.82);backdrop-filter:blur(7px);z-index:100;display:grid;place-items:center;opacity:0;pointer-events:none;transition:opacity .4s}
.veil.on{opacity:1;pointer-events:auto}
.pop{position:relative;width:min(440px,90vw);background:var(--nebula);border-radius:22px;padding:46px 38px;text-align:center;transform:translateY(16px) scale(.97);transition:transform .45s}
.veil.on .pop{transform:none}
.pop .ring{position:absolute;inset:-2px;border-radius:24px;background:var(--spectrum);background-size:300% 100%;animation:spec 6s linear infinite;z-index:-1}
.tick{width:74px;height:74px;margin:0 auto 20px;border-radius:50%;display:grid;place-items:center;font-size:34px;color:#04230f;background:radial-gradient(circle,var(--green),#00a344);box-shadow:0 0 30px rgba(0,200,83,.8),0 0 70px rgba(0,200,83,.35)}
.pop h2{font-family:var(--disp);font-weight:900;font-size:34px;color:var(--gold);margin-bottom:10px}
.confetti{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.confetti span{position:absolute;top:-14px;width:8px;height:14px;opacity:.95;animation:fall linear forwards}
@keyframes fall{to{transform:translateY(110vh) rotate(720deg)}}
@media(max-width:1020px){.cart-layout{grid-template-columns:1fr}.summary{position:static}}

</style>
@endpush
@endsection
