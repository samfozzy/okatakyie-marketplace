<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = $request->user()->vendorProfile->products()
            ->with('images')->latest()->paginate(20);

        $categories = \App\Models\Category::orderBy('name')->get();

        return view('vendor.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $profile = $request->user()->vendorProfile;
        abort_unless($profile?->status === 'approved', 403, 'Shop not yet approved.');

        $data = $request->validate([
            'name'         => 'required|string|max:180',
            'description'  => 'required|string|max:8000',
            'category_id'  => 'required|exists:categories,id',
            'price_cedis'  => 'required|numeric|min:1|max:1000000',
            'compare_at_cedis' => 'nullable|numeric|gt:price_cedis',
            'stock'        => 'required|integer|min:0',
            'region_of_origin' => 'nullable|string|max:60',
            'is_handmade'  => 'boolean',
            'price_includes_delivery' => 'boolean',
            'ships_international'     => 'boolean',
            'weight_kg'    => 'nullable|numeric|min:0.01',
            'images'       => 'required|array|min:1|max:8',
            'images.*'     => 'image|max:4096',
        ]);

        $product = $profile->products()->create([
            ...collect($data)->except(['price_cedis', 'compare_at_cedis', 'images'])->all(),
            'slug'   => Str::slug($data['name']) . '-' . Str::random(5),
            'price_pesewas'      => (int) round($data['price_cedis'] * 100),
            'compare_at_pesewas' => isset($data['compare_at_cedis']) ? (int) round($data['compare_at_cedis'] * 100) : null,
            'status' => 'pending_review', // admin can toggle auto-approve for trusted shops
        ]);

        foreach ($request->file('images') as $i => $file) {
            $product->images()->create(['path' => $file->store('products', 'public'), 'sort' => $i]);
        }

        return redirect()->route('vendor.products.index')->with('status', 'Product submitted for review.');
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->vendor_profile_id === $request->user()->vendorProfile->id, 403);

        $data = $request->validate([
            'name'        => 'sometimes|string|max:180',
            'description' => 'sometimes|string|max:8000',
            'price_cedis' => 'sometimes|numeric|min:1',
            'stock'       => 'sometimes|integer|min:0',
            'status'      => 'sometimes|in:draft,active',
        ]);

        if (isset($data['price_cedis'])) {
            $data['price_pesewas'] = (int) round($data['price_cedis'] * 100);
            unset($data['price_cedis']);
        }

        $product->update($data);

        return back()->with('status', 'Product updated.');
    }

    public function destroy(Request $request, Product $product)
    {
        abort_unless($product->vendor_profile_id === $request->user()->vendorProfile->id, 403);
        $product->delete();

        return back()->with('status', 'Product removed.');
    }
}
