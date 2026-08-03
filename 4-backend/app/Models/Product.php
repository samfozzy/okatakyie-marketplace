<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function vendorProfile() { return $this->belongsTo(VendorProfile::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class)->orderBy('sort'); }
    public function variants() { return $this->hasMany(ProductVariant::class); }
    public function reviews() { return $this->morphMany(Review::class, 'reviewable'); }

}
