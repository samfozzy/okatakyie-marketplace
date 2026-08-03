<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $guarded = [];
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = ['rate_per_ghs' => 'decimal:6', 'is_active' => 'bool', 'rates_updated_at' => 'datetime'];
}
