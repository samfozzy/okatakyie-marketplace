<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /** Reviews only from completed (released) orders — verified purchases only. */
    public function storeProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating'   => 'required|integer|between:1,5',
            'body'     => 'nullable|string|max:3000',
            'photos.*' => 'nullable|image|max:4096',
        ]);

        $order = Order::where('id', $data['order_id'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'released')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->firstOrFail();

        Review::create([
            'user_id'         => $request->user()->id,
            'reviewable_type' => Product::class,
            'reviewable_id'   => $product->id,
            'order_id'        => $order->id,
            'rating'          => $data['rating'],
            'body'            => $data['body'] ?? null,
            'photo_paths'     => collect($request->file('photos', []))->map(fn ($f) => $f->store('reviews', 'public'))->all(),
        ]);

        $this->refreshAggregates($product);

        return back()->with('status', 'Medaase for your review!');
    }

    private function refreshAggregates(Product $product): void
    {
        $stats = Review::where('reviewable_type', Product::class)
            ->where('reviewable_id', $product->id)->where('is_approved', true)
            ->selectRaw('AVG(rating) r, COUNT(*) c')->first();

        $product->update(['rating' => round($stats->r ?? 0, 2)]);

        // Vendor rating = weighted mean of their products' review scores.
        $vendor = $product->vendorProfile;
        $vendor->update(['rating' => round(Review::where('reviewable_type', Product::class)
            ->whereIn('reviewable_id', $vendor->products()->pluck('id'))
            ->where('is_approved', true)->avg('rating') ?? 0, 2)]);
    }
}
