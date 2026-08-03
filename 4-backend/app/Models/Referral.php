<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Referral extends Model
{
    protected $guarded = [];
    protected $casts = ['qualified_at'=>'datetime'];
}
