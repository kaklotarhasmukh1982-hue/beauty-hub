<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponUse extends Model
{
    use HasFactory;

    protected $table = 'coupon_uses';
    
    protected $fillable = [
        'coupon_id',
        'user_id',
        'order_id'
    ];

    // Relationship with Coupon
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
