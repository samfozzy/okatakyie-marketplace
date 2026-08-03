<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiderProfile extends Model
{
    protected $guarded = [];
    protected $casts = ['is_online' => 'bool', 'location_updated_at' => 'datetime'];

    public function user()       { return $this->belongsTo(User::class); }
    public function deliveries() { return $this->hasMany(Delivery::class); }

    public function wallet()
    {
        return Wallet::firstOrCreate(['owner_type' => 'rider', 'owner_id' => $this->id]);
    }

    /** Nearby-online scope for the dispatch engine (Haversine, index-friendly enough at launch scale). */
    public function scopeOnlineNear($query, float $lat, float $lng, float $radiusKm, string $vehicleType)
    {
        return $query->where('is_online', true)
            ->where('status', 'approved')
            ->where('vehicle_type', $vehicleType)
            ->selectRaw('*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance_km', [$lat, $lng, $lat])
            ->having('distance_km', '<=', $radiusKm)
            ->orderBy('distance_km');
    }
}
