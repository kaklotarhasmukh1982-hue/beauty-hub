<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Order;

class BillService
{
    // Tax percentage (18% GST in India)
    protected $taxPercentage = 18;

    /**
     * Generate bill for an order
     */
    public function generateBill(Order $order, $couponCode = null, $discountAmount = 0)
    {
        // Calculate subtotal from order items
        $subtotal = $order->items->sum(function($item) {
            return $item->price * $item->quantity;
        });

        // Calculate tax on subtotal (before discount)
        $taxAmount = ($subtotal * $this->taxPercentage) / 100;

        // Calculate final amount: subtotal + tax - discount
        $finalAmount = ($subtotal + $taxAmount) - $discountAmount;
        $finalAmount = max(0, $finalAmount); // Ensure no negative amount

        // Generate unique bill number
        $billNumber = Bill::generateBillNumber();

        // Create bill record
        $bill = Bill::create([
            'order_id' => $order->id,
            'bill_number' => $billNumber,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'coupon_code' => $couponCode,
            'final_amount' => $finalAmount,
            'bill_date' => now(),
            'notes' => 'Thank you for your purchase! Please keep this bill for your records.'
        ]);

        // Update order with total amount
        $order->update([
            'total_amount' => $finalAmount,
            'coupon_code' => $couponCode
        ]);

        return $bill;
    }

    /**
     * Get bill details with formatted data
     */
    public function getBillDetails(Bill $bill)
    {
        $order = $bill->order;
        $user = $order->user;

        return [
            'bill_number' => $bill->bill_number,
            'bill_date' => $bill->bill_date->format('d-m-Y H:i'),
            'order_id' => $order->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone ?? 'N/A',
            'items' => $order->items->map(function($item) {
                return [
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->price,
                    'total' => $item->price * $item->quantity,
                    'gst' => ($item->price * $item->quantity * 18) / 100
                ];
            })->toArray(),
            'subtotal' => $bill->subtotal,
            'tax_amount' => $bill->tax_amount,
            'tax_percentage' => $this->taxPercentage,
            'discount_amount' => $bill->discount_amount,
            'coupon_code' => $bill->coupon_code,
            'final_amount' => $bill->final_amount,
            'order_status' => $order->order_status,
            'notes' => $bill->notes
        ];
    }

    /**
     * Format currency for display
     */
    public function formatCurrency($amount)
    {
        return '₹' . number_format($amount, 2);
    }

    /**
     * Set custom tax percentage (optional)
     */
    public function setTaxPercentage($percentage)
    {
        $this->taxPercentage = $percentage;
    }

    /**
     * Get bill by bill number
     */
    public function getBillByNumber($billNumber)
    {
        return Bill::where('bill_number', $billNumber)->with(['order.items.product', 'order.user'])->first();
    }

    /**
     * Get all bills for a user
     */
    public function getUserBills($userId)
    {
        return Bill::whereHas('order', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['order.items.product', 'order.user'])->latest()->get();
    }
}
