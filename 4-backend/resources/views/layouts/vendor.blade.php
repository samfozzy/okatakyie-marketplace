<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Vendor Panel') — Okatakyie</title>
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
{{-- Page-specific CSS from the approved prototype, pushed per view --}}
@stack('styles')
</head>
<body>
<div class="shell">
<aside class="side">
  <div class="brand">
    <img src="{{ asset('images/crest.png') }}" alt="crest" style="height:34px;width:auto">
    <span><b>OKATAKYIE</b><small>Vendor Panel</small></span>
  </div>
  <a class="sn @if(request()->routeIs('vendor.dashboard')) on @endif" href="{{ route('vendor.dashboard') }}">📊 {{ __('Dashboard') }}</a>
  <a class="sn @if(request()->routeIs('vendor.products.*')) on @endif" href="{{ route('vendor.products.index') }}">🛍 {{ __('Products') }}</a>
  <a class="sn @if(request()->routeIs('vendor.orders.*')) on @endif" href="{{ route('vendor.orders.index') }}">📦 {{ __('Orders') }}</a>
  <a class="sn @if(request()->routeIs('vendor.earnings')) on @endif" href="{{ route('vendor.earnings') }}">💰 {{ __('Earnings') }}</a>
  <a class="sn @if(request()->routeIs('chat.*')) on @endif" href="{{ route('chat.index') }}">💬 {{ __('Chat') }}</a>
</aside>
<div class="main">
  @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
  @if ($errors->any())
    <div class="errbox">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
  @endif
  @yield('content')
</div>
</div>
@stack('scripts')
</body>
</html>
