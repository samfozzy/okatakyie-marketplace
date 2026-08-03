@extends('layouts.app')
@section('title', 'Ɔkatakyie — Luxury Ghanaian Marketplace')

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
  <div class="sec-head"><div><div class="eyebrow">{{ __('Curated by Ɔkatakyie') }}</div><h2>{{ __('Featured Treasures') }}</h2></div></div>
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
