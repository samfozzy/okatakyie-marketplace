<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingPreference extends Model
{
    protected $guarded = [];
    protected $casts = ['digest_enabled' => 'bool', 'abandoned_cart_enabled' => 'bool', 'unsubscribed_all_at' => 'datetime'];
}
