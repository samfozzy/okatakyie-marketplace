<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    protected $casts = [
        'paid_at' => 'datetime', 'delivered_at' => 'datetime',
        'escrow_release_due_at' => 'datetime', 'released_at' => 'datetime',
    ];

    public function user()          { return $this->belongsTo(User::class); }
    public function vendorProfile() { return $this->belongsTo(VendorProfile::class); }
    public function parent()        { return $this->belongsTo(self::class, 'parent_id'); }
    public function children()      { return $this->hasMany(self::class, 'parent_id'); }
    public function items()         { return $this->hasMany(OrderItem::class); }
    public function events()        { return $this->hasMany(OrderEvent::class); }
    public function payments()      { return $this->hasMany(Payment::class); }
    public function delivery()      { return $this->hasOne(Delivery::class); }
    public function dispute()       { return $this->hasOne(Dispute::class); }

    /** GH₵ display helper — storage is always integer pesewas. */
    public function totalCedis(): string
    {
        return 'GH₵ ' . number_format($this->total_pesewas / 100, 2);
    }
}
