<article class="card">
  <a href="{{ route('product.show', $product->slug) }}">
    <div class="thumb">
      @if ($product->images->first())
        <img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->name }}" loading="lazy">
      @endif
      @if ($product->is_selected)<span class="tag tag-gold">Ɔkatakyie Selected</span>@endif
    </div>
    <div class="cbody">
      <div class="vendor">{{ $product->vendorProfile->shop_name }}</div>
      <h3>{{ $product->name }}</h3>
      <div class="pricebar">
        <span class="price">@price($product->price_pesewas)</span>
        @if ($product->rating > 0)
          <span class="stars">★ {{ number_format($product->rating, 1) }}</span>
        @else
          <span class="newb">✓ {{ __('Verified maker') }}</span>
        @endif
      </div>
    </div>
  </a>
</article>
