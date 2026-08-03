{{-- schema.org Product + Offer + AggregateRating: stars & price in Google results --}}
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->name,
    'description' => Str::limit(strip_tags($product->description), 300),
    'image' => $product->images->map(fn ($i) => asset('storage/' . $i->path))->values(),
    'sku' => 'OKT-P' . $product->id,
    'brand' => ['@type' => 'Brand', 'name' => $product->vendorProfile->shop_name],
    'offers' => [
        '@type' => 'Offer',
        'url' => route('product.show', $product->slug),
        'priceCurrency' => 'GHS',
        'price' => number_format($product->price_pesewas / 100, 2, '.', ''),
        'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'seller' => ['@type' => 'Organization', 'name' => $product->vendorProfile->shop_name],
    ],
    'aggregateRating' => $product->rating > 0 ? [
        '@type' => 'AggregateRating',
        'ratingValue' => (string) $product->rating,
        'reviewCount' => $product->reviews()->where('is_approved', true)->count(),
    ] : null,
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
