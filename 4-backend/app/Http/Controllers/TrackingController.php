<?php

namespace App\Http\Controllers;

use App\Models\BrowsingEvent;
use Illuminate\Http\Request;

/** First-party behavior beacon feeding the recommendation engine. Consent-gated. */
class TrackingController extends Controller
{
    public function store(Request $request)
    {
        if (! $request->cookie('consent_analytics')) {
            return response()->noContent(); // no consent, no tracking — full stop
        }

        $data = $request->validate([
            'event'       => 'required|in:view,search,cart_add,wishlist,share',
            'product_id'  => 'nullable|integer|exists:products,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'search_term' => 'nullable|string|max:120',
        ]);

        BrowsingEvent::create([
            ...$data,
            'user_id'       => $request->user()?->id,
            'session_token' => $request->session()->getId(),
            'created_at'    => now(),
        ]);

        return response()->noContent();
    }
}
