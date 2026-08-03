<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedgerEntry extends Model
{
    protected $guarded = [];
    protected $casts = ['created_at' => 'datetime'];

    public $timestamps = false;

}
