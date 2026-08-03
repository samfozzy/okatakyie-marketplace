<?php

namespace App\Services\Growth;

use App\Models\Product;
use App\Models\BlogPost;
use Illuminate\Support\Str;

/**
 * Inbound discovery — so when a Ghanaian (or diaspora buyer) Googles "buy authentic
 * kente online" or "Ghanaian craft gifts", Okatakyie is what they find. Free, and it
 * compounds: every page and article keeps working for years after it's published.
 *
 * This generates the on-page SEO scaffolding every product and article needs —
 * titles, meta descriptions, structured data, and it surfaces the buyer-intent
 * topics the journal should cover. It publishes NOTHING on its own; it prepares
 * SEO metadata that ships with content a human already approved.
 */
class SeoContentEngine
{
    /** Product SEO: title tag, meta description, and Schema.org Product JSON-LD. */
    public function forProduct(Product $p): array
    {
        $shop = $p->vendorProfile?->shop_name ?? 'Okatakyie';
        $price = number_format($p->price_pesewas / 100, 2);

        return [
            'title'       => Str::limit("{$p->name} — {$shop} | Okatakyie", 60, ''),
            'description' => Str::limit("Buy {$p->name} from {$shop}, handmade in Ghana. "
                            ."Escrow-protected payment, nationwide & international delivery. GH₵{$price}.", 155, ''),
            'jsonld' => [
                '@context' => 'https://schema.org', '@type' => 'Product',
                'name' => $p->name, 'image' => $p->primary_image_url,
                'brand' => ['@type' => 'Brand', 'name' => $shop],
                'offers' => [
                    '@type' => 'Offer', 'priceCurrency' => 'GHS',
                    'price' => $price, 'availability' => 'https://schema.org/InStock',
                    'url' => url("/product/{$p->slug}"),
                ],
            ],
        ];
    }

    /** Article SEO scaffolding for a journal post. */
    public function forArticle(BlogPost $a): array
    {
        return [
            'title'       => Str::limit($a->title.' | Okatakyie Journal', 60, ''),
            'description' => Str::limit($a->excerpt ?: strip_tags($a->body_md), 155, ''),
            'jsonld' => [
                '@context' => 'https://schema.org', '@type' => 'Article',
                'headline' => $a->title, 'image' => $a->hero_image,
                'datePublished' => $a->published_at?->toIso8601String(),
                'author' => ['@type' => 'Organization', 'name' => 'Okatakyie'],
            ],
        ];
    }

    /**
     * Buyer-intent topics the journal should target — the searches real customers
     * type before buying. These become article briefs for OhemaaContentStudio.
     * Grounded in the actual shops so we never write about stock we don't have.
     */
    public function keywordTopics(): array
    {
        $categories = Product::where('status','active')
            ->join('categories','categories.id','=','products.category_id')
            ->distinct()->pluck('categories.name');

        $templates = [
            'How to buy authentic %s online in Ghana',
            'The best %s for gifts and the diaspora',
            'What makes Ghanaian %s special — a buyer\'s guide',
            'Caring for your handmade %s',
        ];

        $topics = [];
        foreach ($categories as $cat) {
            foreach ($templates as $t) $topics[] = sprintf($t, strtolower($cat));
        }
        return $topics;
    }
}
