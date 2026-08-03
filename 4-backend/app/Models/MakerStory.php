<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MakerStory extends Model
{
    protected $guarded = [];
    public function vendorProfile() { return $this->belongsTo(VendorProfile::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
