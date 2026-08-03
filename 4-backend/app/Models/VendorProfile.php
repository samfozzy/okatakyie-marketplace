<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    protected $guarded = [];
    protected $casts = ['registration_paid_at' => 'datetime', 'approved_at' => 'datetime'];

    public function user()     { return $this->belongsTo(User::class); }
    public function products() { return $this->hasMany(Product::class); }
    public function orders()   { return $this->hasMany(Order::class); }

    public function wallet()
    {
        return Wallet::firstOrCreate(['owner_type' => 'vendor', 'owner_id' => $this->id]);
    }
}
