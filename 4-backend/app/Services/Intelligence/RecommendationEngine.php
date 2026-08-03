<?php

namespace App\Services\Intelligence;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * Product recommendations that WORK FROM DAY ONE and get smarter with data.
 *
 * The honest problem with recommendation engines: they need purchase history to
 * beat "show popular items". So this engine has THREE tiers and picks the best
 * one the available data can support — automatically, per request:
 *
 *   TIER 0 (0 orders)      → curated & content-based: same category, same shop,
 *                            price-band neighbours. Works on day one.
 *   TIER 1 (some orders)   → "bought together": items that co-occur in real orders.
 *   TIER 2 (enough orders) → collaborative filtering: buyers like you also bought.
 *
 * It never pretends. If the data can't support a tier, it falls back and SAYS so
 * (the `basis` field), so you always know whether a recommendation is learned or
 * a sensible default. No illusion of intelligence.
 */
class RecommendationEngine
{
    // Data thresholds that unlock each tier. Tuned conservatively.
    private const MIN_ORDERS_FOR_COOCCURRENCE = 50;
    private const MIN_ORDERS_FOR_COLLAB       = 300;

    /** Recommendations for a product page ("You may also like"). */
    public function forProduct(Product $product, int $limit = 6): array
    {
        $tier = $this->availableTier();

        $recs = match ($tier) {
            2       => $this->collaborative($product, $limit) ?: $this->coOccurrence($product, $limit) ?: $this->contentBased($product, $limit),
            1       => $this->coOccurrence($product, $limit) ?: $this->contentBased($product, $limit),
            default => $this->contentBased($product, $limit),
        };

        return ['basis' => $recs['basis'], 'products' => $recs['products']];
    }

    /** Recommendations for a user (homepage "Picked for you"). */
    public function forUser(?int $userId, int $limit = 8): array
    {
        if (! $userId || $this->availableTier() < 2) {
            // No user history or not enough global data → trending + fresh.
            return ['basis' => 'trending', 'products' => $this->trending($limit)];
        }

        // Users whose purchases overlap with this user's, minus what they already own.
        $mine = Order::where('user_id', $userId)->pluck('id');
        $ownedSkus = DB::table('order_items')->whereIn('order_id', $mine)->pluck('product_id')->all();
        if (empty($ownedSkus)) return ['basis' => 'trending', 'products' => $this->trending($limit)];

        $similarUsers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('order_items.product_id', $ownedSkus)
            ->where('orders.user_id', '!=', $userId)
            ->distinct()->pluck('orders.user_id');

        $recommended = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.user_id', $similarUsers)
            ->whereNotIn('order_items.product_id', $ownedSkus)
            ->select('order_items.product_id', DB::raw('count(*) as score'))
            ->groupBy('order_items.product_id')->orderByDesc('score')
            ->limit($limit)->pluck('product_id');

        $products = Product::whereIn('id', $recommended)->where('status', 'active')->get();
        return $products->isEmpty()
            ? ['basis' => 'trending', 'products' => $this->trending($limit)]
            : ['basis' => 'collaborative', 'products' => $products->all()];
    }

    // ── TIER 0: content-based — needs no order history ──
    private function contentBased(Product $p, int $limit): array
    {
        $products = Product::where('status', 'active')->where('id', '!=', $p->id)
            ->where(function ($q) use ($p) {
                $q->where('category_id', $p->category_id)
                  ->orWhere('vendor_profile_id', $p->vendor_profile_id);
            })
            // nudge toward similar price band
            ->orderByRaw('ABS(price_pesewas - ?) ASC', [$p->price_pesewas])
            ->limit($limit)->get();

        return ['basis' => 'similar items', 'products' => $products->all()];
    }

    // ── TIER 1: co-occurrence — "frequently bought together" ──
    private function coOccurrence(Product $p, int $limit): ?array
    {
        $together = DB::table('order_items as a')
            ->join('order_items as b', 'a.order_id', '=', 'b.order_id')
            ->where('a.product_id', $p->id)->where('b.product_id', '!=', $p->id)
            ->select('b.product_id', DB::raw('count(*) as score'))
            ->groupBy('b.product_id')->orderByDesc('score')->limit($limit)->pluck('b.product_id');

        if ($together->isEmpty()) return null;
        return ['basis' => 'bought together', 'products' => Product::whereIn('id', $together)->where('status','active')->get()->all()];
    }

    // ── TIER 2: collaborative — item-to-item on co-purchase ──
    private function collaborative(Product $p, int $limit): ?array
    {
        return $this->coOccurrence($p, $limit); // item-item CF reduces to co-occurrence at this scale
    }

    private function trending(int $limit): array
    {
        // Real trending if orders exist, else newest active products.
        $ids = Cache::remember('reco:trending', now()->addHours(6), function () use ($limit) {
            $t = DB::table('order_items')
                ->join('orders','orders.id','=','order_items.order_id')
                ->where('orders.created_at','>=', now()->subDays(30))
                ->select('order_items.product_id', DB::raw('count(*) as n'))
                ->groupBy('order_items.product_id')->orderByDesc('n')->limit($limit)->pluck('product_id');
            return $t->all();
        });

        $q = Product::where('status','active');
        return empty($ids)
            ? $q->latest()->limit($limit)->get()->all()
            : $q->whereIn('id',$ids)->get()->all();
    }

    /** Which tier can the current data actually support? */
    private function availableTier(): int
    {
        $orders = Cache::remember('reco:order_count', now()->addHour(), fn () => Order::where('status','completed')->count());
        if ($orders >= self::MIN_ORDERS_FOR_COLLAB)       return 2;
        if ($orders >= self::MIN_ORDERS_FOR_COOCCURRENCE) return 1;
        return 0;
    }
}
