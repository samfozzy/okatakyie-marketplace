<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\MakerStory;
use App\Models\Product;

/**
 * The integration layer the critic demanded: prototypes become Blade views fed
 * by real data. home.blade.php is the reference conversion — every remaining
 * prototype follows the identical pattern (loop the models, keep the classes).
 */
class StorefrontController extends Controller
{
    public function home()
    {
        return view('storefront.home', [
            'slides'     => HeroSlide::where('is_active', true)->orderBy('sort')->get(),
            'categories' => Category::displayable()->orderBy('sort')->limit(9)->get(),
            'featured'   => Product::where('status', 'active')->where('is_featured', true)
                                ->with(['images', 'vendorProfile:id,shop_name'])->limit(6)->get(),
            'newest'     => Product::where('status', 'active')->latest()
                                ->with(['images', 'vendorProfile:id,shop_name'])->limit(4)->get(),
            'trending'   => Product::where('status', 'active')->orderByDesc('sales_count')
                                ->with(['images', 'vendorProfile:id,shop_name'])->limit(4)->get(),
            'stories'    => MakerStory::where('is_published', true)
                                ->with('vendorProfile:id,shop_name')->orderBy('sort')->limit(3)->get(),
        ]);
    }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->where('status', 'active')
            ->with(['images', 'variants', 'vendorProfile', 'category',
                    'reviews' => fn ($q) => $q->where('is_approved', true)->latest()->limit(10)])
            ->firstOrFail();

        return view('storefront.product', [
            'product' => $product,
            'related' => app(\App\Services\Marketing\RecommendationService::class)->forProduct($product),
        ]);
    }
}
