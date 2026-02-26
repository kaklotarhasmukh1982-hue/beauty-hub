<?php

namespace App\Services;

use App\Models\Coupon;
use Carbon\Carbon;

class CouponService
{
    /**
     * Validate coupon with detailed error messages
     */
    public function validateCoupon($couponCode, $cartTotal, $userId = null)
    {
        $response = [
            'valid' => false,
            'message' => '',
            'coupon' => null,
            'discount' => 0
        ];

        // Check if code is empty
        if (empty($couponCode)) {
            $response['message'] = 'Coupon code is required!';
            return $response;
        }

        $code = strtoupper(trim($couponCode));

        // Check if coupon exists
        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon) {
            $response['message'] = 'Invalid coupon code! Coupon does not exist.';
            return $response;
        }

        // Check if coupon is active
        if (!$coupon->status) {
            $response['message'] = 'This coupon is currently inactive!';
            return $response;
        }

        // Check expiry date
        if (Carbon::parse($coupon->expiry_date)->isPast()) {
            $response['message'] = 'This coupon has expired on ' . Carbon::parse($coupon->expiry_date)->format('d-m-Y');
            return $response;
        }

        // Check minimum purchase amount
        if ($coupon->min_amount && $cartTotal < $coupon->min_amount) {
            $response['message'] = 'Minimum purchase amount required is ₹' . number_format($coupon->min_amount, 2) . 
                                   '. Your cart total is ₹' . number_format($cartTotal, 2);
            return $response;
        }

        // Check if user already used this coupon (if userId provided)
        if ($userId && $coupon->isUsedByUser($userId)) {
            $response['message'] = 'You have already used this coupon! This coupon can only be used once per customer.';
            return $response;
        }

        // Calculate discount
        $discount = $this->calculateDiscount($cartTotal, $coupon);

        // Coupon is valid
        $response['valid'] = true;
        $response['message'] = 'Coupon applied successfully!';
        $response['coupon'] = [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'min_amount' => $coupon->min_amount
        ];
        $response['discount'] = $discount;

        return $response;
    }

    /**
     * Calculate discount amount based on coupon type
     */
    public function calculateDiscount($cartTotal, $coupon)
    {
        if ($coupon->type === 'fixed') {
            // Fixed discount - ensure it doesn't exceed cart total
            return min($coupon->value, $cartTotal);
        } else {
            // Percentage discount (type = 'percent')
            $discount = ($cartTotal * $coupon->value) / 100;
            // Ensure discount doesn't exceed 100% of cart
            return min($discount, $cartTotal);
        }
    }

    /**
     * Get coupon details
     */
    public function getCouponDetails($couponCode)
    {
        $code = strtoupper(trim($couponCode));
        return Coupon::where('code', $code)
                     ->where('status', true)
                     ->where('expiry_date', '>', now())
                     ->first();
    }

    /**
     * Check if user is eligible for coupon
     */
    public function isUserEligible($couponCode, $userId)
    {
        $code = strtoupper(trim($couponCode));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return false;
        }

        return !$coupon->isUsedByUser($userId);
    }
}
