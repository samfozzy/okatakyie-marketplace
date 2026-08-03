<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function children() { return $this->hasMany(self::class, 'parent_id'); }
    public function products() { return $this->hasMany(Product::class); }

    /**
     * Merchandising discipline: a category appears on the storefront only once it
     * holds enough live products to feel curated, not abandoned (default 15,
     * admin-tunable via the category_min_products setting). Depth beats coverage.
     */
    public function scopeDisplayable($query)
    {
        $min = (int) (\App\Models\Setting::find('category_min_products')?->value ?? 15);

        return $query->where('is_active', true)
            ->whereHas('products', fn ($q) => $q->where('status', 'active'), '>=', $min);
    }

}
