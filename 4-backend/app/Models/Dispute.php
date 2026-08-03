<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    protected $guarded = [];
    protected $casts = ['evidence_paths' => 'array', 'vendor_evidence' => 'array', 'buyer_flagged' => 'bool', 'resolved_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }

}
