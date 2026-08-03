<?php

namespace App\Services\Marketing;

use App\Models\BrowsingEvent;
use App\Models\Product;
use App\Models\ProductRecommendation;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Phase-1 recommendations: transparent, cheap, effective on shared hosting.
 *  co_purchase — products bought together in released orders
 *  similar     — same category, adjacent price band
 * The nightly command materializes pairs; reads are single indexed lookups.
 * (Phase 2: collaborative filtering. Phase 3: Claude-written email copy.)
 */
class RecommendationService
{
    public function rebuild(): void
    {
        // Customers-also-bought: co-occurrence across released sub-orders.
        $pairs = DB::table('order_items as a')
            ->join('order_items as b', fn ($j) => $j->on('a.order_id', '=', 'b.order_id')->whereColumn('a.product_id', '!=', 'b.product_id'))
            ->join('orders', 'orders.id', '=', 'a.order_id')
            ->where('orders.status', 'released')
            ->groupBy('a.product_id', 'b.product_id')
            ->select('a.product_id', 'b.product_id as recommended_id', DB::raw('COUNT(*) as score'))
            ->havingRaw('COUNT(*) >= 2')
            ->limit(20000)->get();

        foreach ($pairs as $p) {
            ProductRecommendation::updateOrCreate(
                ['product_id' => $p->product_id, 'recommended_id' => $p->recommended_id, 'kind' => 'co_purchase'],
                ['score' => $p->score]);
        }

        // Similar: same category, price within ±40%.
        Product::where('status', 'active')->chunkById(200, function ($products) {
            foreach ($products as $product) {
                Product::where('status', 'active')
                    ->where('category_id', $product->category_id)
                    ->where('id', '!=', $product->id)
                    ->whereBetween('price_pesewas', [(int) ($product->price_pesewas * .6), (int) ($product->price_pesewas * 1.4)])
                    ->orderByDesc('sales_count')->limit(8)->pluck('id')
                    ->each(fn ($id, $i) => ProductRecommendation::updateOrCreate(
                        ['product_id' => $product->id, 'recommended_id' => $id, 'kind' => 'similar'],
                        ['score' => 100 - $i]));
            }
        });
    }

    /** "You may also love" on product pages. */
    public function forProduct(Product $product, int $limit = 4): Collection
    {
        return Product::whereIn('id',
                ProductRecommendation::where('product_id', $product->id)
                    ->orderByDesc('score')->limit($limit * 2)->pluck('recommended_id'))
            ->where('status', 'active')->with('images')->limit($limit)->get();
    }

    /** Personalized picks for the weekly digest + the "For You" feed. */
    public function forUser(User $user, int $limit = 6): Collection
    {
        $topCategories = BrowsingEvent::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('category_id')
            ->select('category_id', DB::raw('COUNT(*) c'))
            ->groupBy('category_id')->orderByDesc('c')->limit(3)->pluck('category_id');

        if ($topCategories->isEmpty()) {
            return Product::where('status', 'active')->orderByDesc('sales_count')->with('images')->limit($limit)->get();
        }

        return Product::where('status', 'active')
            ->whereIn('category_id', $topCategories)
            ->whereNotIn('id', BrowsingEvent::where('user_id', $user->id)->where('event', 'view')
                ->whereNotNull('product_id')->limit(200)->pluck('product_id')) // fresh picks, not re-runs
            ->orderByDesc('sales_count')->with('images')->limit($limit)->get();
    }
}
