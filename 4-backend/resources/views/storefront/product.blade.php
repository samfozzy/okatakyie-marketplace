@extends('layouts.app')
@section('title', $product->seo_title ?? $product->name)

{{-- Conversion of the approved product-page prototype, following the same
     pattern as storefront/home.blade.php: same classes, real data. --}}
@section('content')

<div class="crumbs">
  <a href="{{ route('home') }}">{{ __('Home') }}</a>
  @if ($product->category)
    / <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
  @endif
  / <span style="color:var(--ivory)">{{ $product->name }}</span>
</div>

<div class="pdp">
  {{-- gallery --}}
  <div class="gal reveal">
    <div class="gal-main" id="galMain">
      @if ($product->images->first())
        <img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->name }}" style="width:100%;border-radius:14px">
      @endif
    </div>
    @if ($product->images->count() > 1)
      <div class="gal-thumbs" id="galThumbs">
        @foreach ($product->images as $image)
          <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $product->name }}" data-full="{{ asset('storage/'.$image->path) }}" style="cursor:pointer">
        @endforeach
      </div>
    @endif
  </div>

  {{-- info --}}
  <div class="info reveal">
    <div style="display:flex;gap:8px;margin-bottom:14px">
      @if ($product->is_handmade)<span class="tag tag-hot">{{ __('Handmade') }}</span>@endif
      <a href="{{ route('security.policy') }}" title="{{ __('How escrow protects you') }}" class="tag tag-esc" style="text-decoration:none">🛡 {{ __('Escrow Protected — how it works') }}</a>
    </div>
    <h1>{{ $product->name }}</h1>
    <div class="meta">
      <span class="fnd">{{ $product->vendorProfile->shop_name }}</span>
      ·
      @if ($product->stock > 0)
        <span style="color:var(--green)">{{ __('In stock') }} — {{ $product->stock }} {{ __('left') }}</span>
      @else
        <span style="color:var(--muted)">{{ __('Out of stock') }}</span>
      @endif
      ·
      @if ($product->rating > 0)
        <span>★ {{ number_format($product->rating, 1) }} ({{ $product->reviews->count() }})</span>
      @else
        <span style="color:var(--muted)">{{ __('Be the first to review') }}</span>
      @endif
    </div>
    <div class="pricebox">
      <span class="price big">@price($product->price_pesewas)</span>
      @if ($product->compare_at_pesewas && $product->compare_at_pesewas > $product->price_pesewas)
        <s>@price($product->compare_at_pesewas)</s>
        <span class="save">{{ __('Save') }} {{ round((1 - $product->price_pesewas / $product->compare_at_pesewas) * 100) }}%</span>
      @endif
    </div>

    @if ($product->variants->isNotEmpty())
      <div class="opt"><label>{{ __('Options') }}</label>
        <div class="chips">
          @foreach ($product->variants as $variant)
            <button type="button" class="chip @if($loop->first) on @endif" data-variant="{{ $variant->id }}" data-delta="{{ $variant->price_delta_pesewas }}">
              {{ $variant->name }}
            </button>
          @endforeach
        </div>
      </div>
    @endif

    <form method="POST" action="{{ route('cart.add') }}" class="buyrow-form">
      @csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">
      <input type="hidden" name="variant_id" id="selectedVariant" value="{{ $product->variants->first()->id ?? '' }}">
      <div class="buyrow">
        <div class="qty"><button type="button" id="qm">−</button><span id="qv">1</span><button type="button" id="qp">+</button><input type="hidden" name="quantity" id="qtyInput" value="1"></div>
        <button type="submit" class="btn btn-gold" style="flex:1" @if($product->stock < 1) disabled @endif>{{ __('Add to Cart') }}</button>
      </div>
    </form>
    <form method="POST" action="{{ route('chat.start') }}">
      @csrf
      <input type="hidden" name="vendor_profile_id" value="{{ $product->vendorProfile->id }}">
      <input type="hidden" name="product_id" value="{{ $product->id }}">
      <button type="submit" class="btn btn-ghost" style="width:100%;margin-top:12px">💬 {{ __('Chat with Vendor') }}</button>
    </form>

    <div class="sharerow">{{ __('Share') }}:
      <a class="shbtn" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($product->name.' on Okatakyie: '.route('product.show', $product->slug)) }}">WhatsApp</a>
      <a class="shbtn" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text={{ urlencode($product->name.' on Okatakyie') }}&url={{ urlencode(route('product.show', $product->slug)) }}">X</a>
      <a class="shbtn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('product.show', $product->slug)) }}">Facebook</a>
    </div>

    {{-- vendor card --}}
    <div class="vcard">
      <div class="vava">{{ strtoupper(substr($product->vendorProfile->shop_name, 0, 2)) }}</div>
      <div><b>{{ $product->vendorProfile->shop_name }}</b>
        <div style="font-size:12.5px;color:var(--muted)">
          @if ($product->region_of_origin){{ $product->region_of_origin }} · @endif KYC Verified ✓
        </div>
      </div>
      <a class="btn btn-ghost" style="padding:10px 18px;margin-left:auto" href="#">{{ __('Visit Shop') }}</a>
    </div>
  </div>
</div>

{{-- tabs --}}
<div class="ptabs reveal">
  <div class="ptab-row">
    <button type="button" class="ptab on" data-p="desc">{{ __('Description') }}</button>
    <button type="button" class="ptab" data-p="spec">{{ __('Specifications') }}</button>
    <button type="button" class="ptab" data-p="rev">{{ __('Reviews') }} ({{ $product->reviews->count() }})</button>
  </div>
  <div class="ppane on" id="p-desc"><p>{{ $product->description }}</p></div>
  <div class="ppane" id="p-spec"><table class="spec">
    @if ($product->region_of_origin)<tr><td>{{ __('Region of origin') }}</td><td>{{ $product->region_of_origin }}</td></tr>@endif
    <tr><td>{{ __('Handmade') }}</td><td>{{ $product->is_handmade ? __('Yes') : __('No') }}</td></tr>
    @if ($product->weight_kg)<tr><td>{{ __('Weight') }}</td><td>{{ $product->weight_kg }} kg</td></tr>@endif
    <tr><td>{{ __('Ships internationally') }}</td><td>{{ $product->ships_international ? __('Yes') : __('No') }}</td></tr>
  </table></div>
  <div class="ppane" id="p-rev">
    @forelse ($product->reviews as $review)
      <div class="review-row" style="padding:16px 0;border-bottom:1px solid rgba(255,255,255,.08)">
        <div style="display:flex;justify-content:space-between">
          <b>{{ $review->user->name }}</b>
          <span>{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
        </div>
        @if ($review->body)<p style="color:var(--muted);margin-top:6px">{{ $review->body }}</p>@endif
      </div>
    @empty
      <div style="text-align:center;padding:34px 0">
        <span class="newb">✓ {{ __('Founding vendor — KYC verified') }}</span>
        <p style="margin-top:16px;color:var(--muted);max-width:520px;margin-left:auto;margin-right:auto">
          {{ __('No reviews yet — be the first. Every review on Okatakyie comes only from a verified, escrow-completed purchase, so every star you will ever see here is real.') }}
        </p>
      </div>
    @endforelse
  </div>
</div>

{{-- related --}}
@if ($related->isNotEmpty())
<div class="reveal" style="margin-top:70px">
  <div class="eyebrow">{{ __('You may also love') }}</div>
  <div class="rel rail">
    @foreach ($related as $item)
      @include('storefront.partials.product-card', ['product' => $item])
    @endforeach
  </div>
</div>
@endif

@push('scripts')
<script>
(function(){
  var qv = document.getElementById('qv'), qi = document.getElementById('qtyInput');
  var n = 1;
  document.getElementById('qm')?.addEventListener('click', function(){ if(n>1){n--; qv.textContent=n; qi.value=n;} });
  document.getElementById('qp')?.addEventListener('click', function(){ n++; qv.textContent=n; qi.value=n; });

  document.querySelectorAll('.chip[data-variant]').forEach(function(chip){
    chip.addEventListener('click', function(){
      document.querySelectorAll('.chip[data-variant]').forEach(function(c){ c.classList.remove('on'); });
      chip.classList.add('on');
      document.getElementById('selectedVariant').value = chip.dataset.variant;
    });
  });

  var thumbs = document.querySelectorAll('#galThumbs img');
  var main = document.getElementById('galMain');
  thumbs.forEach(function(t){
    t.addEventListener('click', function(){
      main.innerHTML = '<img src="'+t.dataset.full+'" style="width:100%;border-radius:14px">';
    });
  });

  document.querySelectorAll('.ptab').forEach(function(tab){
    tab.addEventListener('click', function(){
      document.querySelectorAll('.ptab').forEach(function(t){ t.classList.remove('on'); });
      document.querySelectorAll('.ppane').forEach(function(p){ p.classList.remove('on'); });
      tab.classList.add('on');
      document.getElementById('p-'+tab.dataset.p).classList.add('on');
    });
  });
})();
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
.sharerow{display:flex;align-items:center;gap:9px;flex-wrap:wrap;margin-top:14px;font-family:var(--num);font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
.shbtn{font-family:var(--num);font-size:11px;font-weight:700;letter-spacing:.06em;padding:8px 14px;border-radius:999px;background:var(--nebula);border:1px solid rgba(107,155,232,.28);color:var(--ivory);cursor:pointer;transition:.3s;text-transform:none}
.shbtn:hover{border-color:#25D366;box-shadow:0 0 14px rgba(37,211,102,.4)}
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
.shrow{display:flex;gap:9px;margin-top:14px;flex-wrap:wrap}
.shbtn{font-family:var(--num);font-size:11.5px;font-weight:700;letter-spacing:.06em;padding:10px 16px;border-radius:999px;border:1px solid rgba(107,155,232,.3);color:var(--muted);cursor:pointer;transition:.3s;background:var(--nebula)}
.shbtn:hover{color:var(--ivory);border-color:var(--glow);box-shadow:0 0 14px rgba(107,155,232,.4)}
.shbtn.wa{background:rgba(37,211,102,.14);border-color:rgba(37,211,102,.55);color:#25D366}
.shbtn.wa:hover{box-shadow:0 0 18px rgba(37,211,102,.55);color:#5cf09a}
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

.pdp{display:grid;grid-template-columns:1.05fr .95fr;gap:44px;padding-top:26px}
.gal-main{height:480px;border-radius:22px;border:1px solid rgba(210,164,66,.3);display:grid;place-items:center;position:relative;overflow:hidden}
.gal-main::before{content:"";position:absolute;top:0;left:0;right:0;height:2px;background:var(--spectrum);background-size:300% 100%;animation:spec 20s linear infinite}
.gal-main svg{width:150px;height:150px;filter:drop-shadow(0 0 24px rgba(210,164,66,.6))}
.gal-thumbs{display:flex;gap:12px;margin-top:14px}
.gt{width:86px;height:86px;border-radius:14px;border:1px solid rgba(107,155,232,.25);display:grid;place-items:center;cursor:pointer;transition:.3s}
.gt svg{width:38px;height:38px}
.gt.on,.gt:hover{border-color:var(--gold);box-shadow:0 0 16px rgba(210,164,66,.45)}
.info h1{font-family:var(--disp);font-weight:700;font-size:clamp(20px,2.4vw,28px);line-height:1.25;margin-bottom:12px}
.meta{font-size:13.5px;margin-bottom:18px}
.pricebox{display:flex;align-items:baseline;gap:14px;margin-bottom:26px}
.price.big{font-size:32px}
.pricebox s{color:var(--muted)}
.save{font-family:var(--num);font-size:11.5px;font-weight:700;letter-spacing:.08em;color:var(--green);background:rgba(0,200,83,.14);border:1px solid rgba(0,200,83,.4);padding:4px 10px;border-radius:999px}
.opt{margin-bottom:18px}
.opt label{font-family:var(--num);font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:9px}
.chips{display:flex;gap:9px;flex-wrap:wrap}
.chip{font-family:var(--num);font-size:12.5px;font-weight:600;padding:9px 18px;border-radius:999px;background:var(--nebula);border:1px solid rgba(107,155,232,.25);color:var(--muted);cursor:pointer;transition:.3s}
.chip.on{color:#241a00;background:linear-gradient(135deg,var(--gold-soft),var(--gold));box-shadow:0 0 14px rgba(210,164,66,.5)}
.chip:not(.on):hover{border-color:var(--glow);color:var(--ivory)}
.buyrow{display:flex;gap:14px;margin-top:26px}
.qty{display:flex;align-items:center;gap:4px;background:var(--nebula);border:1px solid rgba(107,155,232,.25);border-radius:999px;padding:5px}
.qty button{width:40px;height:40px;border-radius:50%;background:none;border:0;color:var(--gold);font-size:19px;cursor:pointer}
.qty button:hover{background:rgba(210,164,66,.15)}
.qty span{font-family:var(--num);font-weight:700;min-width:28px;text-align:center}
.deliv{margin-top:26px;background:var(--nebula);border:1px solid rgba(41,121,255,.3);border-radius:16px;padding:20px}
.deliv b{font-family:var(--num);font-size:11.5px;letter-spacing:.18em;text-transform:uppercase;color:var(--blue)}
.deliv-row{display:flex;gap:10px;margin:12px 0}
.deliv select{flex:1;background:var(--void);border:1px solid rgba(107,155,232,.25);border-radius:12px;color:var(--ivory);font-family:var(--body);padding:11px 14px;outline:0}
.deliv-out{font-size:13.5px;color:var(--muted)}
.deliv-out b{color:var(--green);font-size:13.5px;letter-spacing:0;text-transform:none}
.vcard{margin-top:22px;display:flex;align-items:center;gap:14px;background:var(--nebula);border:1px solid rgba(210,164,66,.3);border-radius:16px;padding:16px 18px}
.vava{width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,var(--gold-soft),var(--gold));color:#241a00;font-family:var(--num);font-weight:700;display:grid;place-items:center;flex-shrink:0}
.ptabs{margin-top:64px}
.ptab-row{display:flex;gap:10px;border-bottom:1px solid rgba(107,155,232,.18);margin-bottom:26px}
.ptab{font-family:var(--num);font-size:12.5px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:13px 20px;background:none;border:0;border-bottom:2px solid transparent;color:var(--muted);cursor:pointer;transition:.3s}
.ptab.on{color:var(--gold);border-color:var(--gold);text-shadow:0 0 12px rgba(210,164,66,.6)}
.ppane{display:none;max-width:820px;color:var(--muted);font-size:15px}
.ppane.on{display:block}
.spec{width:100%;border-collapse:collapse}
.spec td{padding:12px 14px;border-bottom:1px solid rgba(107,155,232,.12);font-size:14px}
.spec td:first-child{font-family:var(--num);font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--gold);width:220px}
.rev{display:flex;gap:14px;padding:18px 0;border-bottom:1px solid rgba(107,155,232,.12)}
.rev p{font-size:14px;margin-top:5px}
.rel{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-top:18px}
@media(max-width:1020px){.pdp{grid-template-columns:1fr}.rel{grid-template-columns:repeat(2,1fr)}.gal-main{height:360px}}
@media(max-width:560px){.rel{grid-template-columns:1fr}.buyrow{flex-wrap:wrap}}

</style>
@endpush
@endsection
