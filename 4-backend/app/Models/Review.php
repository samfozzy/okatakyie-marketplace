<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $guarded = [];
    protected $casts = ['photo_paths' => 'array'];

    public function user() { return $this->belongsTo(User::class); }
    public function reviewable() { return $this->morphTo(); }

}
