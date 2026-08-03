<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];
    protected $casts = ['callback_payload' => 'array', 'paid_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }

}
