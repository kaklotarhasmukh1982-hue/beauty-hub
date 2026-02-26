<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
    'user_id',
    'total_amount',
    'discount_amount',
    'coupon_code',
    'order_status'
];



public function items()
{
    return $this->hasMany(\App\Models\OrderItem::class);
}

public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

public function bill()
{
    return $this->hasOne(\App\Models\Bill::class);
}



}
