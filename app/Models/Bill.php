<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'bill_number',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'coupon_code',
        'final_amount',
        'bill_date',
        'notes'
    ];

    protected $casts = [
        'bill_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'final_amount' => 'decimal:2'
    ];

    // Relationship with Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Generate bill number
    public static function generateBillNumber()
    {
        $lastBill = self::latest('id')->first();
        $lastNumber = $lastBill ? (int)substr($lastBill->bill_number, -6) : 0;
        return 'BILL' . str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
    }
}
