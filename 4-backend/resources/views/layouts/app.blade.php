<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Okatakyie') — Shop with Prestige</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
{{-- Venus-luxury design system: tokens match the approved prototypes 1:1 --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;500;700;900&family=Manrope:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{--void:#060D1F;--nebula:#0E1B3A;--gold:#D2A442;--gold-soft:#F9E9A2;--magenta:#E91E8C;--orange:#FF7A00;
--green:#00C853;--blue:#2979FF;--glow:#6B9BE8;--ivory:#F7F3E9;--muted:#A79FC0;
--disp:'Unbounded',sans-serif;--body:'Manrope',sans-serif;--num:'Space Grotesk',monospace;
--spectrum:linear-gradient(90deg,var(--magenta),var(--orange),var(--green),var(--blue),var(--magenta))}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--void);color:var(--ivory);font-family:var(--body);line-height:1.6}
.hairline{height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
@keyframes spec{to{background-position:300% 0}}
.wrap{max-width:1280px;margin:0 auto;padding:0 24px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;font-family:var(--num);font-weight:700;
font-size:13px;letter-spacing:.12em;text-transform:uppercase;padding:15px 30px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:.3s}
.btn-gold{background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00}
.btn-gold:hover{box-shadow:0 0 26px rgba(210,164,66,.75)}
.flash{background:rgba(0,200,83,.12);border:1px solid rgba(0,200,83,.4);color:var(--green);border-radius:12px;padding:12px 18px;margin:18px 0;font-size:14px}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}

        /* Ohemaa royal wordmark — Cinzel serif + gold-plate relief (matches the logo) */
        .ohemaa-mark{font-family:'Cinzel',serif;font-weight:700;letter-spacing:.14em;
          background:linear-gradient(180deg,#FDF9CB 0%,#F9E9A2 18%,#E8BC55 42%,#D2A442 62%,#A47621 84%,#603C08 100%);
          -webkit-background-clip:text;background-clip:text;color:transparent;
          text-shadow:0 1px 0 rgba(96,60,8,.35),0 2px 3px rgba(0,0,0,.4)}
    </style>
@stack('styles')
</head>
<body>
<div class="hairline"></div>
@include('partials.header')
<main class="wrap">
  @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
  @yield('content')
</main>
<div class="hairline"></div>
@include('partials.footer')
@stack('scripts')
</body>
</html>
