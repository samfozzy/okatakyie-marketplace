@extends('layouts.app')
@section('title', 'Okatakyie — Luxury Ghanaian Marketplace')

{{-- Reference conversion of the approved homepage prototype: same classes, real data.
     The full design-system CSS ships in public/css/okatakyie.css (extracted from the
     prototypes); remaining pages convert by following this exact looping pattern. --}}
@section('content')

{{-- Hero slideshow: admin-managed slides replace the hardcoded three --}}
<div class="hero" id="hero">
  @foreach ($slides as $slide)
    <div class="slide @if($loop->first) on @endif">
      <div class="slide-art" style="background-image:url('{{ asset('storage/'.$slide->image_path) }}')"></div>
      <div class="wrap hero-copy">
        @if ($slide->eyebrow)<div class="eyebrow">{{ $slide->eyebrow }}</div>@endif
        <h1><span class="glitch" data-text="{{ $slide->headline }}">{{ $slide->headline }}</span></h1>
        @if ($slide->subtext)<p>{{ $slide->subtext }}</p>@endif
        @if ($slide->cta_label)<a class="btn btn-gold" href="{{ $slide->cta_url }}">{{ $slide->cta_label }}</a>@endif
      </div>
    </div>
  @endforeach
  <div class="dots">@foreach ($slides as $slide)<span class="dot @if($loop->first) on @endif" data-i="{{ $loop->index }}"></span>@endforeach</div>
</div>
<div class="hairline"></div>

{{-- Category bento: only displayable (15+ product) categories render; honest-empty tile closes the grid --}}
<section id="categories"><div class="wrap">
  <div class="sec-head"><div><div class="eyebrow">{{ __('Shop by Craft') }}</div><h2>{{ __('The Divisions') }}</h2></div></div>
  <div class="bento">
    @foreach ($categories as $category)
      <div class="tile @if($loop->first) t-big @endif" style="--ring: {{ $category->glow_color }}">
        <a href="{{ route('category.show', $category->slug) }}">
          <h3>{{ $category->name }}</h3><span>{{ __('Founding collection') }}</span>
        </a>
      </div>
    @endforeach
    <div class="tile t-wide tile-soon"><h3>{{ __('More divisions opening soon') }}</h3><span>{{ __('New founding makers are being verified — depth before breadth.') }}</span></div>
  </div>
</div></section>

{{-- Featured products: real listings with @price rendering in the visitor's currency --}}
<section id="featured"><div class="wrap">
  <div class="sec-head"><div><div class="eyebrow">{{ __('Curated by Okatakyie') }}</div><h2>{{ __('Featured Treasures') }}</h2></div></div>
  <div class="rail">
    @forelse ($featured as $product)
      @include('storefront.partials.product-card', ['product' => $product])
    @empty
      <p class="empty-note">{{ __('Founding collections are being photographed — opening soon.') }}</p>
    @endforelse
  </div>
</div></section>

{{-- Stories from the Makers: published stories only; section hides when empty --}}
@if ($stories->isNotEmpty())
<section><div class="wrap">
  <div class="sec-head"><div><div class="eyebrow">Real hands. Real craft.</div><h2>{{ __('Stories from the Makers') }}</h2></div>
    <a class="sec-link" href="{{ route('stories.index') }}">{{ __('All Stories →') }}</a></div>
  <div class="stories">
    @foreach ($stories as $story)
      <a class="story" href="{{ $story->video_url }}" style="background-image:url('{{ asset('storage/'.$story->thumbnail_path) }}')">
        <div class="playb">▶</div><span class="sdur">{{ gmdate('i:s', $story->duration_seconds) }}</span>
        <span>{{ $story->vendorProfile->shop_name }}</span><h3>{{ $story->title }}</h3>
      </a>
    @endforeach
  </div>
</div></section>
@endif
@endsection

@push('styles')
<style>

:root{
  --void:#060D1F; --nebula:#0E1B3A; --nebula-2:#241543;
  --gold:#D2A442; --gold-soft:#F9E9A2;
  --magenta:#E91E8C; --orange:#FF7A00; --green:#00C853; --blue:#2979FF;
  --glow:#6B9BE8; --ivory:#F7F3E9; --muted:#A79FC0;
  --disp:'Unbounded',sans-serif; --body:'Manrope',sans-serif; --num:'Space Grotesk',monospace;
  --spectrum:linear-gradient(90deg,var(--magenta),var(--orange),var(--green),var(--blue),var(--magenta));
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{background:var(--void);color:var(--ivory);font-family:var(--body);line-height:1.6;overflow-x:hidden}
/* ambient venus atmosphere */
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
.mkrow{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.mk .mkv{position:relative;aspect-ratio:9/12;border-radius:18px;display:grid;place-items:center;border:1px solid rgba(210,164,66,.3);cursor:pointer;transition:.35s;overflow:hidden}
.mk .mkv:hover{transform:translateY(-4px);box-shadow:0 0 26px rgba(210,164,66,.4)}
.mkplay{width:58px;height:58px;border-radius:50%;display:grid;place-items:center;background:rgba(6,13,31,.65);border:1px solid #D2A442;color:#D2A442;font-size:19px;backdrop-filter:blur(4px)}
.mkdur{position:absolute;bottom:12px;right:14px;font-family:var(--num);font-size:11px;color:var(--ivory);background:rgba(6,13,31,.7);border-radius:999px;padding:3px 10px}
.mk b{display:block;font-family:var(--disp);font-weight:500;font-size:15px;margin:14px 0 6px}
.mk p{font-size:13px;color:var(--muted)}
.socialbar{margin-top:30px;text-align:center;font-family:var(--num);font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.socialbar a{color:#D2A442;margin-left:18px;border-bottom:1px solid transparent;transition:.25s}
.socialbar a:hover{border-color:#D2A442;text-shadow:0 0 12px rgba(210,164,66,.6)}
@media(max-width:860px){.mkrow{grid-template-columns:1fr;max-width:340px;margin:0 auto}}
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
.stories{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.story{position:relative;border-radius:20px;overflow:hidden;border:1px solid rgba(210,164,66,.3);height:340px;display:flex;flex-direction:column;justify-content:flex-end;padding:22px;cursor:pointer;transition:.35s}
.story:hover{transform:translateY(-4px);box-shadow:0 0 28px rgba(210,164,66,.35)}
.story::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 30%,rgba(7,4,16,.9));z-index:1}
.story .sart{position:absolute;inset:0}
.story h3{font-family:var(--disp);font-weight:500;font-size:17px;position:relative;z-index:2}
.story span{font-family:var(--num);font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#D2A442;position:relative;z-index:2}
.playb{position:absolute;top:50%;left:50%;transform:translate(-50%,-70%);z-index:2;width:62px;height:62px;border-radius:50%;background:rgba(210,164,66,.92);display:grid;place-items:center;font-size:20px;color:#241a00;box-shadow:0 0 26px rgba(210,164,66,.7);transition:.3s}
.story:hover .playb{transform:translate(-50%,-70%) scale(1.12)}
.story span.sdur{position:absolute;top:14px;right:14px;margin:0;z-index:2;font-family:var(--num);font-size:10.5px;background:rgba(7,4,16,.7);border:1px solid rgba(210,164,66,.4);border-radius:999px;padding:4px 10px;color:var(--ivory)}
@media(max-width:860px){.stories{grid-template-columns:1fr}.story{height:280px}}
::selection{background:var(--gold);color:var(--void)}
/* custom scrollbar */
::-webkit-scrollbar{width:10px}
::-webkit-scrollbar-track{background:var(--void)}
::-webkit-scrollbar-thumb{background:linear-gradient(180deg,var(--gold),#7A5410);border-radius:8px;border:2px solid var(--void)}
::-webkit-scrollbar-thumb:hover{background:linear-gradient(180deg,var(--magenta),var(--orange),var(--green),var(--blue))}
a{color:inherit;text-decoration:none}
img{max-width:100%}
.wrap{max-width:1280px;margin:0 auto;padding:0 24px}
/* signature spectrum hairline */
.hairline{height:2px;background:var(--spectrum);background-size:300% 100%;animation:spectrumShift 20s linear infinite}
@keyframes spectrumShift{to{background-position:300% 0}}

/* ── announcement ── */
.announce{background:#040A18;font-family:var(--num);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--gold-soft);text-align:center;padding:9px 16px}
.announce b{color:var(--ivory)}

/* ── header ── */
header{position:sticky;top:0;z-index:50;background:rgba(6,13,31,.82);backdrop-filter:blur(14px);border-bottom:1px solid rgba(210,164,66,.15)}
.nav{display:flex;align-items:center;gap:28px;height:72px}
.logo{display:flex;align-items:center;gap:12px}
.logo svg{width:34px;height:34px}
.logo-word{font-family:'Cinzel',serif;font-weight:800;font-size:19px;letter-spacing:.1em;background:linear-gradient(180deg,#FDF9CB 0%,#F9E9A2 28%,#D2A442 58%,#A47621 82%,#603C08 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.logo-word small{display:block;font-family:'Cinzel',serif;font-weight:600;font-size:9px;letter-spacing:.4em;color:#D2A442;-webkit-text-fill-color:#D2A442;text-transform:uppercase;margin-top:2px}
.menu{display:flex;gap:26px;font-size:14px;font-weight:600;color:var(--muted)}
.menu a{position:relative;padding:6px 0;transition:color .25s}
.menu a:hover{color:var(--ivory)}
.menu a::after{content:"";position:absolute;left:0;bottom:0;width:0;height:2px;background:var(--spectrum);transition:width .3s}
.menu a:hover::after{width:100%}
.search{flex:1;max-width:380px;margin-left:auto;display:flex;align-items:center;gap:10px;background:var(--nebula);border:1px solid rgba(107,155,232,.22);border-radius:999px;padding:9px 18px;font-size:13.5px;color:var(--muted);transition:.3s}
.search:focus-within{border-color:var(--glow);box-shadow:0 0 18px rgba(107,155,232,.35)}
.search input{flex:1;background:none;border:0;outline:0;color:var(--ivory);font-family:var(--body);font-size:13.5px}
.icons{display:flex;gap:8px}
.icon-btn{position:relative;width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:var(--nebula);border:1px solid rgba(107,155,232,.18);cursor:pointer;transition:.3s;color:var(--ivory)}
.icon-btn:hover{border-color:var(--gold);box-shadow:0 0 16px rgba(210,164,66,.45)}
.badge{position:absolute;top:-5px;right:-5px;background:var(--magenta);font-family:var(--num);font-size:10px;font-weight:700;min-width:17px;height:17px;border-radius:9px;display:grid;place-items:center;box-shadow:0 0 10px rgba(233,30,140,.7)}
.burger{display:none}

/* ── buttons ── */
.btn{display:inline-flex;align-items:center;gap:10px;font-family:var(--num);font-weight:700;font-size:13px;letter-spacing:.12em;text-transform:uppercase;padding:15px 30px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:.3s}
.btn-gold{background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00}
.btn-gold:hover{box-shadow:0 0 26px rgba(210,164,66,.75),0 0 60px rgba(210,164,66,.3);transform:translateY(-2px)}
.btn-ghost{background:transparent;color:var(--ivory);border-color:rgba(107,155,232,.4)}
.btn-ghost:hover{border-color:var(--glow);box-shadow:0 0 22px rgba(107,155,232,.5)}

/* ── hero ── */
.hero{position:relative;height:min(78vh,680px);min-height:480px;overflow:hidden}
.slide{position:absolute;inset:0;opacity:0;transition:opacity .9s;display:flex;align-items:center}
.slide.on{opacity:1}
.slide-art{position:absolute;inset:0;background-size:cover;transform:scale(1);animation:none}
.slide.on .slide-art{animation:kenburns 9s ease-out forwards}
@keyframes kenburns{from{transform:scale(1)}to{transform:scale(1.08)}}
.slide-art::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(6,13,31,.92) 8%,rgba(6,13,31,.55) 48%,rgba(6,13,31,.15))}
.s1 .slide-art{background:
  radial-gradient(600px 400px at 75% 30%,rgba(210,164,66,.35),transparent 60%),
  repeating-linear-gradient(45deg,#0E1B3A 0 26px,#241543 26px 52px,#14284f 52px 78px,#3d0f2e 78px 104px)}
.s2 .slide-art{background:
  radial-gradient(600px 420px at 70% 60%,rgba(233,30,140,.3),transparent 60%),
  repeating-linear-gradient(-30deg,#241543 0 30px,#0E1B3A 30px 60px,#4a1a08 60px 90px,#0e2c1c 90px 120px)}
.s3 .slide-art{background:
  radial-gradient(620px 430px at 72% 40%,rgba(41,121,255,.28),transparent 60%),
  repeating-linear-gradient(90deg,#0E1B3A 0 34px,#0E1B3A 34px 68px,#3a2c07 68px 102px,#2b0c3d 102px 136px)}
.hero-copy{position:relative;z-index:2;max-width:640px}
.eyebrow{font-family:var(--num);font-size:12px;letter-spacing:.36em;text-transform:uppercase;color:var(--gold);margin-bottom:18px}
.hero h1{font-family:var(--disp);font-weight:900;font-size:clamp(30px,5.4vw,62px);line-height:1.08;letter-spacing:.01em;margin-bottom:20px}
.hero h1 .lux{background:linear-gradient(100deg,var(--gold-soft),var(--gold) 55%,#FDF9CB);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{color:var(--muted);font-size:16.5px;max-width:480px;margin-bottom:32px}
.hero-ctas{display:flex;gap:16px;flex-wrap:wrap}
.dots{position:absolute;bottom:26px;left:50%;transform:translateX(-50%);z-index:3;display:flex;gap:10px}
.dot{width:34px;height:3px;border-radius:2px;background:rgba(247,243,233,.22);cursor:pointer;transition:.3s}
.dot.on{background:var(--gold);box-shadow:0 0 10px rgba(210,164,66,.8)}

/* glitch */
.glitch{position:relative;display:inline-block}
.glitch::before,.glitch::after{content:attr(data-text);position:absolute;inset:0;opacity:0;pointer-events:none}
.glitching::before{opacity:.85;color:var(--magenta);animation:gl1 .32s steps(2,end)}
.glitching::after{opacity:.85;color:var(--blue);animation:gl2 .32s steps(2,end)}
@keyframes gl1{20%{transform:translate(-4px,2px);clip-path:inset(10% 0 55% 0)}60%{transform:translate(3px,-2px);clip-path:inset(60% 0 8% 0)}100%{transform:none;clip-path:inset(0)}}
@keyframes gl2{20%{transform:translate(4px,-2px);clip-path:inset(50% 0 20% 0)}60%{transform:translate(-3px,2px);clip-path:inset(5% 0 70% 0)}100%{transform:none;clip-path:inset(0)}}

/* ── sections ── */
section{padding:74px 0}
.sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:38px}
.sec-head h2{font-family:var(--disp);font-weight:700;font-size:clamp(21px,2.6vw,30px);letter-spacing:.02em}
.sec-head .eyebrow{margin-bottom:10px}
.sec-link{font-family:var(--num);font-size:12.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--gold);white-space:nowrap;border-bottom:1px solid transparent;transition:.3s}
.sec-link:hover{border-color:var(--gold);text-shadow:0 0 12px rgba(210,164,66,.7)}

/* bento categories */
.bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:150px;gap:16px}
.tile{position:relative;border-radius:20px;overflow:hidden;padding:22px;display:flex;flex-direction:column;justify-content:flex-end;background:var(--nebula);border:1px solid transparent;cursor:pointer;transition:transform .35s,box-shadow .35s,border-color .35s}
.tile .pat{position:absolute;inset:0;opacity:.85;background-size:cover;background-position:center;transition:transform .5s,opacity .35s}
.tile-scrim{position:absolute;inset:0;background:linear-gradient(180deg,rgba(6,13,31,.15) 0%,rgba(6,13,31,.55) 55%,rgba(6,13,31,.92) 100%)}
.tile h3,.tile span{position:relative;z-index:2;text-shadow:0 2px 12px rgba(0,0,0,.85)}
.tile:hover{transform:translateY(-4px)}
.tile:hover .pat{transform:scale(1.06);opacity:1}
.tile h3{font-family:var(--disp);font-weight:500;font-size:16px;position:relative}
.tile span{font-family:var(--num);font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);position:relative}
.t-big{grid-column:span 2;grid-row:span 2}
.t-wide{grid-column:span 2}
.glow-m{border-color:rgba(233,30,140,.35)} .glow-m:hover{box-shadow:0 0 0 1px var(--magenta),0 0 28px rgba(233,30,140,.45)}
.glow-o{border-color:rgba(255,122,0,.35)}  .glow-o:hover{box-shadow:0 0 0 1px var(--orange),0 0 28px rgba(255,122,0,.45)}
.glow-g{border-color:rgba(0,200,83,.35)}   .glow-g:hover{box-shadow:0 0 0 1px var(--green),0 0 28px rgba(0,200,83,.42)}
.glow-b{border-color:rgba(41,121,255,.35)} .glow-b:hover{box-shadow:0 0 0 1px var(--blue),0 0 28px rgba(41,121,255,.45)}
.glow-au{border-color:rgba(210,164,66,.4)} .glow-au:hover{box-shadow:0 0 0 1px var(--gold),0 0 30px rgba(210,164,66,.5)}
.p-kente{background:repeating-linear-gradient(45deg,#3d2a05 0 14px,#5c1230 14px 28px,#0e3d24 28px 42px,#122a52 42px 56px)}
.p-beads{background:radial-gradient(circle 26px at 25% 30%,#E91E8C 40%,transparent 42%),radial-gradient(circle 22px at 62% 55%,#2979FF 40%,transparent 42%),radial-gradient(circle 24px at 35% 80%,#FF7A00 40%,transparent 42%),radial-gradient(circle 20px at 82% 25%,#00C853 40%,transparent 42%),#0E1B3A}
.p-home{background:repeating-radial-gradient(circle at 50% 50%,#4a2c0a 0 12px,#0E1B3A 12px 26px)}
.p-shea{background:radial-gradient(circle at 30% 30%,#F9E9A2 0 8%,transparent 9%),radial-gradient(circle at 70% 60%,#F9E9A2 0 6%,transparent 7%),linear-gradient(140deg,#3a2f10,#0E1B3A)}
.p-food{background:repeating-linear-gradient(90deg,#4a1a08 0 18px,#2c3a10 18px 36px,#0E1B3A 36px 54px)}
.p-art{background:conic-gradient(from 40deg,#3d0f2e,#14284f,#0e3d24,#4a2c0a,#3d0f2e)}
.p-drum{background:repeating-conic-gradient(#241543 0 22deg,#4a2c0a 22deg 44deg)}

/* product cards */
.rail{display:grid;grid-auto-flow:column;grid-auto-columns:262px;gap:18px;overflow-x:auto;padding:4px 4px 22px;scrollbar-width:thin}
.grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.card{position:relative;background:var(--nebula);border-radius:18px;overflow:hidden;border:1px solid rgba(107,155,232,.14);transition:transform .35s,box-shadow .35s}
.card::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spectrumShift 20s linear infinite;z-index:2}
.card:hover{transform:translateY(-5px);box-shadow:0 14px 40px rgba(0,0,0,.5),0 0 24px rgba(107,155,232,.28)}
.thumb{height:190px;position:relative;display:grid;place-items:center}
.thumb svg{width:74px;height:74px;opacity:.9;filter:drop-shadow(0 0 14px rgba(210,164,66,.5))}
.tag{position:absolute;top:12px;left:12px;font-family:var(--num);font-size:10.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:5px 11px;border-radius:999px}
.tag-hot{background:var(--magenta);box-shadow:0 0 14px rgba(233,30,140,.7)}
.tag-new{background:var(--green);color:#04230f;box-shadow:0 0 14px rgba(0,200,83,.6)}
.cbody{padding:16px 18px 20px}
.cbody .vendor{font-family:var(--num);font-size:10.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.cbody h3{font-size:15px;font-weight:700;margin:6px 0 10px;line-height:1.35}
.pricebar{display:flex;align-items:center;justify-content:space-between}
.price{font-family:var(--num);font-weight:700;font-size:17px;color:var(--gold)}
.price s{color:var(--muted);font-weight:400;font-size:12px;margin-left:7px}
.stars{font-size:12px;color:var(--orange);letter-spacing:1px}
.add{margin-top:14px;width:100%;justify-content:center;padding:11px}

/* tabs */
.tabs{display:flex;gap:10px;margin-bottom:30px}
.tab{font-family:var(--num);font-size:12.5px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:10px 22px;border-radius:999px;background:var(--nebula);border:1px solid rgba(107,155,232,.2);color:var(--muted);cursor:pointer;transition:.3s}
.tab.on{color:#241a00;background:linear-gradient(135deg,var(--gold-soft),var(--gold));box-shadow:0 0 18px rgba(210,164,66,.5)}
.pane{display:none}.pane.on{display:grid}

/* ad slot */
.adslot{border:1px dashed rgba(107,155,232,.35);border-radius:18px;padding:34px;text-align:center;color:var(--muted);background:rgba(14,27,58,.5)}
.adslot b{display:block;font-family:var(--num);letter-spacing:.22em;text-transform:uppercase;font-size:11.5px;color:var(--glow);margin-bottom:6px}
.adslot small{font-size:12.5px}

/* vendor spotlight */
.spot{display:grid;grid-template-columns:1.1fr .9fr;gap:0;border-radius:24px;overflow:hidden;border:1px solid rgba(210,164,66,.3)}
.spot-art{min-height:320px;background:radial-gradient(400px 260px at 60% 40%,rgba(210,164,66,.4),transparent 65%),repeating-linear-gradient(45deg,#3d2a05 0 20px,#5c1230 20px 40px,#0e3d24 40px 60px,#122a52 60px 80px)}
.spot-body{background:var(--nebula);padding:46px}
.spot-body h2{font-family:var(--disp);font-weight:700;font-size:24px;margin:10px 0 14px}
.spot-body p{color:var(--muted);margin-bottom:26px;font-size:15px}

/* delivery strip */
.deliver{border-radius:24px;padding:52px 46px;display:flex;align-items:center;justify-content:space-between;gap:26px;flex-wrap:wrap;background:linear-gradient(120deg,rgba(233,30,140,.18),rgba(255,122,0,.14),rgba(0,200,83,.14),rgba(41,121,255,.18)),var(--nebula);border:1px solid rgba(107,155,232,.28)}
.deliver h2{font-family:var(--disp);font-weight:700;font-size:clamp(20px,2.6vw,28px);margin-bottom:8px}
.deliver p{color:var(--muted);max-width:520px}
.deliver .veh{font-family:var(--num);font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--gold-soft);margin-top:12px}

/* trust */
.trust{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.trust div{background:var(--nebula);border:1px solid rgba(107,155,232,.16);border-radius:16px;padding:24px;text-align:center;transition:.3s}
.trust div:hover{border-color:var(--gold);box-shadow:0 0 20px rgba(210,164,66,.3)}
.trust b{display:block;font-family:var(--num);font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:6px}
.trust span{font-size:13px;color:var(--muted)}

/* footer */
footer{background:#040A18;padding:56px 0 30px;margin-top:20px}
.fgrid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:36px;margin-bottom:40px}
.fgrid h4{font-family:var(--num);font-size:12px;letter-spacing:.22em;text-transform:uppercase;color:var(--gold);margin-bottom:16px}
.fgrid a{display:block;color:var(--muted);font-size:13.5px;padding:5px 0;transition:.25s}
.fgrid a:hover{color:var(--ivory);text-shadow:0 0 10px rgba(107,155,232,.6)}
.fgrid p{color:var(--muted);font-size:13.5px;max-width:280px;margin-top:12px}
.copy{color:#5e5680;font-family:var(--num);font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;text-align:center;padding-top:26px;border-top:1px solid rgba(107,155,232,.1)}

/* welcome popup */
.veil{position:fixed;inset:0;background:rgba(7,4,16,.78);backdrop-filter:blur(6px);z-index:100;display:grid;place-items:center;opacity:0;pointer-events:none;transition:opacity .4s}
.veil.on{opacity:1;pointer-events:auto}
.pop{position:relative;width:min(430px,90vw);background:var(--nebula);border-radius:22px;padding:44px 38px;text-align:center;transform:translateY(16px);transition:transform .4s}
.veil.on .pop{transform:none}
.pop::before{content:"";position:absolute;inset:-2px;border-radius:24px;background:var(--spectrum);background-size:300% 100%;animation:spectrumShift 5s linear infinite;z-index:-1;filter:saturate(1.25) brightness(1.1)}
.pop .adk{width:60px;height:60px;margin:0 auto 18px;filter:drop-shadow(0 0 16px rgba(210,164,66,.7))}
.pop h2{font-family:var(--disp);font-weight:700;font-size:25px;margin-bottom:8px;color:var(--gold)}
.pop p{color:var(--muted);font-size:14.5px;margin-bottom:26px}
.pop .x{position:absolute;top:14px;right:16px;background:none;border:0;color:var(--muted);font-size:20px;cursor:pointer}
.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s,transform .7s}
.reveal.in{opacity:1;transform:none}

@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation:none!important;transition:none!important}
  /* keep the subtle brand shimmer even with reduced motion */
  .pop::before,.okconsole::before,.estep::before,.authcard::before{animation-duration:8s!important;animation-iteration-count:infinite!important}
  .pop::before{animation-name:spectrumShift!important}
}
@media (max-width:1020px){
  .grid4{grid-template-columns:repeat(2,1fr)}
  .bento{grid-template-columns:repeat(2,1fr)}
  .menu,.search{display:none}
  .burger{display:grid}
  .spot{grid-template-columns:1fr}
  .trust{grid-template-columns:repeat(2,1fr)}
  .fgrid{grid-template-columns:1fr 1fr}
}
@media (max-width:560px){
  .grid4{grid-template-columns:1fr}
  .bento{grid-auto-rows:130px}
  .t-big{grid-column:span 2}
  section{padding:52px 0}
}

/* homepage product cards (populated) */
.rail{display:flex;gap:20px;overflow-x:auto;padding:8px 2px 18px;scroll-snap-type:x mandatory;scrollbar-width:thin}
.rail-card{flex:0 0 280px;scroll-snap-align:start}
.rail-card,.gcard{background:var(--nebula);border:1px solid rgba(210,164,66,.28);border-radius:16px;overflow:hidden;transition:.25s;cursor:pointer}
.rail-card:hover,.gcard:hover{transform:translateY(-4px);box-shadow:0 14px 40px rgba(0,0,0,.45);border-color:rgba(210,164,66,.6)}
.gc-img{position:relative;aspect-ratio:1;overflow:hidden;background:#0a1428;border-bottom:1px solid rgba(210,164,66,.2)}
.gc-img img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;object-position:center;display:block;margin:0;padding:0}
.gc-shop{position:absolute;bottom:8px;left:8px;font-family:var(--num);font-size:9.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--ivory);background:rgba(6,13,31,.78);border:1px solid rgba(210,164,66,.4);border-radius:99px;padding:3px 9px}
.gc-b{padding:12px 13px}
.gc-b h4{font-size:14.5px;font-family:var(--disp);font-weight:600;margin-bottom:8px;line-height:1.3;min-height:36px}
.gc-f{display:flex;align-items:center;justify-content:space-between}
.gc-p{font-family:var(--num);font-size:15px;color:var(--gold2)}
.gc-btn{background:linear-gradient(160deg,#FDF9CB,#D2A442 60%,#A47621);color:#241a00;border:0;border-radius:8px;padding:6px 12px;font-weight:700;font-size:11.5px;cursor:pointer}
.grid4{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media(max-width:900px){.grid4{grid-template-columns:repeat(2,1fr)}}

</style>
@endpush
