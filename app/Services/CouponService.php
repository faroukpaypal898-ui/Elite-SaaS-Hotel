<?php

namespace App\Services;

use App\Models\Coupon;
use Carbon\Carbon;

class CouponService
{
    /**
     * Validate a coupon code for a given hotel and amount.
     */
    public function validate($code, $hotelId, $amount)
    {
        $coupon = Coupon::where('code', strtoupper($code))
            ->where('hotel_id', $hotelId)
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Invalid coupon code.'];
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return ['valid' => false, 'message' => 'This coupon has expired.'];
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon has reached its usage limit.'];
        }

        if ($amount < $coupon->min_purchase) {
            return ['valid' => false, 'message' => "Minimum purchase of $" . number_format($coupon->min_purchase, 2) . " required."];
        }

        return ['valid' => true, 'coupon' => $coupon];
    }

    /**
     * Apply a coupon and return the discount amount.
     */
    public function apply(Coupon $coupon, $amount)
    {
        $discount = $coupon->calculateDiscount($amount);
        
        // Increment usage count
        $coupon->increment('used_count');

        return $discount;
    }
}
