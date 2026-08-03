<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token', 'two_factor_secret'];
    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'bool'];

    public function vendorProfile() { return $this->hasOne(VendorProfile::class); }
    public function riderProfile()  { return $this->hasOne(RiderProfile::class); }
    public function addresses()     { return $this->hasMany(Address::class); }
    public function orders()        { return $this->hasMany(Order::class); }
    public function emailLogs()     { return $this->hasMany(EmailLog::class); }
    public function marketingPreference() { return $this->hasOne(MarketingPreference::class); }
    public function wishlist()      { return $this->hasMany(Wishlist::class); }

    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isVendor(): bool { return $this->role === 'vendor'; }
    public function isRider(): bool  { return $this->role === 'rider'; }
}
