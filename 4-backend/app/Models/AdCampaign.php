<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdCampaign extends Model
{
    protected $guarded = [];
    protected $casts = ['audience'=>'array','platforms'=>'array','results'=>'array','launched_at'=>'datetime'];
}
