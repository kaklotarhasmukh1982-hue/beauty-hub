<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_amount',
        'expiry_date',
        'status'
    ];

    // Relationship with CouponUse (track who used this coupon)
    public function uses()
    {
        return $this->hasMany(CouponUse::class);
    }

    // Check if specific user already used this coupon
    public function isUsedByUser($userId)
    {
        return $this->uses()->where('user_id', $userId)->exists();
    }

    // Get usage count
    public function getUsageCount()
    {
        return $this->uses()->count();
    }
}

