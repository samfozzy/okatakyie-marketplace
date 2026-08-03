<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\VendorProfile;
use Illuminate\Support\Facades\Cache;

/** Auto-regenerating XML sitemaps: products, categories, vendors, pages. */
class SitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHours(6), function () {
            $urls = collect([['loc' => route('home'), 'priority' => '1.0']])
                ->merge(Category::where('is_active', true)->get()
                    ->map(fn ($c) => ['loc' => route('category.show', $c->slug), 'priority' => '0.8']))
                ->merge(Product::where('status', 'active')->latest('updated_at')->limit(5000)->get()
                    ->map(fn ($p) => ['loc' => route('product.show', $p->slug), 'lastmod' => $p->updated_at->toDateString(), 'priority' => '0.7']))
                ->merge(VendorProfile::where('status', 'approved')->get()
                    ->map(fn ($v) => ['loc' => url("/shop/{$v->slug}"), 'priority' => '0.6']))
                ->merge(Page::where('is_published', true)->get()
                    ->map(fn ($p) => ['loc' => route('page.show', $p->slug), 'priority' => '0.3']));

            $body = $urls->map(function ($u) {
                $lastmod = isset($u['lastmod']) ? "<lastmod>{$u['lastmod']}</lastmod>" : '';
                return "<url><loc>{$u['loc']}</loc>{$lastmod}<priority>{$u['priority']}</priority></url>";
            })->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?>'
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . $body . '</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
