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
{{-- Shared standalone-form design system (authcard, labels, inputs, role
     selector, checkboxes) - extracted from the approved auth prototype.
     Used by login, register, password reset, and vendor/rider onboarding -
     was previously missing entirely, meaning those pages rendered unstyled. --}}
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

.cat-hero{padding:34px 0 8px}
.cat-hero h1{font-family:var(--disp);font-weight:700;font-size:clamp(24px,3.4vw,38px);margin-bottom:10px}
.cat-hero p{color:var(--muted);max-width:560px}
.cat-layout{display:grid;grid-template-columns:262px 1fr;gap:34px;padding-top:28px}
.filters{background:var(--nebula);border:1px solid rgba(107,155,232,.18);border-radius:18px;padding:24px;height:fit-content;position:sticky;top:96px}
.fgroup{margin-bottom:24px}
.fgroup h4{font-family:var(--num);font-size:11px;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);margin-bottom:13px}
.fRow{display:flex;align-items:center;gap:8px}
.fRow input{width:100%;background:var(--void);border:1px solid rgba(107,155,232,.25);border-radius:10px;color:var(--ivory);padding:9px 11px;font-family:var(--num);outline:0}
.fRow input:focus{border-color:var(--glow)}
.check{display:flex;align-items:center;gap:11px;font-size:13.5px;color:var(--muted);padding:6px 0;cursor:pointer;transition:color .25s}
.check:hover{color:var(--ivory)}
.check input{display:none}
.check i{width:18px;height:18px;border-radius:6px;border:1px solid rgba(107,155,232,.4);display:grid;place-items:center;transition:.25s;flex-shrink:0}
.check input:checked+i{background:linear-gradient(135deg,var(--gold-soft),var(--gold));border-color:var(--gold);box-shadow:0 0 10px rgba(210,164,66,.6)}
.check input:checked+i::after{content:"✓";font-size:11px;color:#241a00;font-weight:800}
.toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px}
.sort{background:var(--nebula);border:1px solid rgba(107,155,232,.25);border-radius:999px;color:var(--ivory);font-family:var(--num);font-size:12.5px;padding:10px 18px;outline:0;cursor:pointer}
.pgrid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.pgrid .btn{width:100%;padding:11px;margin-top:13px}
.pager{display:flex;align-items:center;justify-content:center;gap:9px;margin-top:44px}
.pg{width:42px;height:42px;border-radius:12px;background:var(--nebula);border:1px solid rgba(107,155,232,.22);color:var(--muted);font-family:var(--num);font-weight:700;cursor:pointer;transition:.3s}
.pg.on{color:#241a00;background:linear-gradient(135deg,var(--gold-soft),var(--gold));box-shadow:0 0 16px rgba(210,164,66,.5)}
.pg:not(.on):hover{border-color:var(--glow);color:var(--ivory);box-shadow:0 0 14px rgba(107,155,232,.4)}
@media(max-width:1120px){.pgrid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:1020px){.cat-layout{grid-template-columns:1fr}.filters{position:static}}
@media(max-width:860px){.pgrid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.pgrid{grid-template-columns:1fr}}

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
<script>
/* Scroll-reveal trigger. The .reveal/.reveal.in CSS was extracted from every
   prototype's <style> block throughout this project, but this companion
   script - the part that actually makes .reveal content visible - lives in
   each prototype's <script> block, which was never carried over. Without
   this, every element marked .reveal stays at its CSS-defined opacity:0
   forever. Confirmed as the root cause of a real production report: the
   homepage's header rendered correctly but the entire main content area
   was invisible. */
document.addEventListener('DOMContentLoaded', function () {
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), {threshold: .12});
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
});
</script>
@stack('scripts')
</body>
</html>
