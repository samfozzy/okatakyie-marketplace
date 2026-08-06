<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Cart works for guests and logged-in customers alike, matching the carts
 * table's design (user_id nullable, session_token for guests). A guest's
 * cart is found by a UUID stored in their session; if they log in later,
 * the guest cart's items merge into their user cart on next add/view.
 */
class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->currentCart($request);

        return view('cart.index', [
            'cart'  => $cart,
            'items' => $cart->items()->with(['product.images', 'product.vendorProfile', 'variant'])->get(),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity'   => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->status !== 'active') {
            return back()->withErrors(['product' => 'This product is not currently available.']);
        }

        $cart = $this->currentCart($request);

        $item = CartItem::firstOrNew([
            'cart_id'            => $cart->id,
            'product_id'         => $product->id,
            'product_variant_id' => $data['variant_id'] ?? null,
        ]);

        $item->qty = ($item->exists ? $item->qty : 0) + $data['quantity'];
        $item->save();

        return redirect()->route('cart.index')->with('status', "{$product->name} added to your cart.");
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:50']]);
        $item->update(['qty' => $data['quantity']]);

        return back();
    }

    public function remove(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);
        $item->delete();

        return back()->with('status', 'Item removed from your cart.');
    }

    /**
     * Find-or-create the cart for this visitor. Logged-in: by user_id.
     * Guest: by a UUID kept in their session under 'cart_session_token'.
     */
    private function currentCart(Request $request): Cart
    {
        if ($request->user()) {
            return Cart::firstOrCreate(['user_id' => $request->user()->id]);
        }

        $token = $request->session()->get('cart_session_token');

        if (! $token) {
            $token = (string) Str::uuid();
            $request->session()->put('cart_session_token', $token);
        }

        return Cart::firstOrCreate(['session_token' => $token]);
    }

    /** A cart item can only be touched by the cart it actually belongs to. */
    private function authorizeItem(Request $request, CartItem $item): void
    {
        $cart = $this->currentCart($request);
        abort_unless($item->cart_id === $cart->id, 403);
    }
}
