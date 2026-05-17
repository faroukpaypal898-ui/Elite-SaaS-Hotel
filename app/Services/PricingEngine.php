<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\RoomVariant;
use App\Models\PricingRule;
use App\Models\Booking;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

/**
 * PricingEngine — Calculates guest stay costs with BIGINT precision.
 * 
 * All internal arithmetic is done in minor currency units (cents).
 */
class PricingEngine
{
    /**
     * Calculate the total price for a stay.
     * 
     * @param RoomVariant $variant
     * @param string $checkIn (Y-m-d)
     * @param string $checkOut (Y-m-d)
     * @return array [total => int, breakdown => array, original_total => int]
     */
    public function calculate(RoomVariant $variant, string $checkIn, string $checkOut): array
    {
        $hotelId = $variant->room->hotel_id ?? $variant->hotel_id;
        $baseRate = (int) $variant->price; // Base rate in cents
        
        $startDate = Carbon::parse($checkIn);
        $endDate = Carbon::parse($checkOut);
        
        // Ensure at least 1 night if dates are same
        $nights = (int) $startDate->diffInDays($endDate);
        if ($nights < 1) $nights = 1;

        $originalTotal = $baseRate * $nights;
        $finalTotal = 0;
        $breakdown = [];

        // Pre-load active rules for this hotel
        $rules = PricingRule::where('hotel_id', $hotelId)
            ->where('is_active', true)
            ->orderBy('priority', 'desc')
            ->get();

        $hasOccupancyRule = $rules->where('type', 'occupancy')->isNotEmpty();
        $hotelBookings    = collect();
        $totalVariants    = 0;

        if ($hasOccupancyRule) {
            $totalVariants = RoomVariant::whereHas('room', function($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId)->where('status', 1);
            })->count();
            
            $hotelBookings = Booking::where('hotel_id', $hotelId)
                ->whereIn('status', ['confirmed', 'pending'])
                ->where('check_in', '<', $endDate->format('Y-m-d'))
                ->where('check_out', '>', $startDate->format('Y-m-d'))
                ->get();
        }

        // Iterate through each night of the stay
        $period = CarbonPeriod::create($startDate, $endDate->copy()->subDay() ?: $startDate);

        foreach ($period as $date) {
            $dailyRate = $baseRate;
            $appliedRules = [];
            $dateString = $date->format('Y-m-d');

            // Dynamic Occupancy Calculation
            $dailyOccupancyRate = 0.0;
            if ($hasOccupancyRule && $totalVariants > 0) {
                $activeOnThisDate = $hotelBookings->filter(function($b) use ($dateString) {
                    return $b->check_in <= $dateString && $b->check_out > $dateString;
                })->count();
                $dailyOccupancyRate = ($activeOnThisDate / $totalVariants) * 100;
            }

            foreach ($rules as $rule) {
                // 0. Manual Override Rule (Strict Priority)
                if ($rule->type === 'manual_override') {
                    $start = Carbon::parse($rule->start_date);
                    $end = Carbon::parse($rule->end_date);
                    if ($date->between($start, $end)) {
                        if ($rule->adjustment_type === 'percentage') {
                            $dailyRate = (int) ($baseRate * (1 + ($rule->adjustment_value / 100)));
                        } else {
                            // Fixed means exactly this price (in cents)
                            $dailyRate = (int) $rule->adjustment_value;
                        }

                        $appliedRules[] = [
                            'name' => 'MANUAL OVERRIDE: ' . $rule->name,
                            'adjustment' => $dailyRate - $baseRate
                        ];
                        
                        break;
                    }
                    continue;
                }

                $isApplicable = false;

                // 1. Season / Special Event
                if (in_array($rule->type, ['season', 'special_event'])) {
                    if ($rule->start_date && $rule->end_date) {
                        $start = Carbon::parse($rule->start_date);
                        $end = Carbon::parse($rule->end_date);
                        if ($date->between($start, $end)) {
                            $isApplicable = true;
                        }
                    }
                }
                
                // 2. Weekend
                if ($rule->type === 'weekend' && $date->isWeekend()) {
                    $isApplicable = true;
                }

                // 3. Occupancy
                if ($rule->type === 'occupancy') {
                    if ($rule->min_occupancy_percentage !== null && $dailyOccupancyRate >= $rule->min_occupancy_percentage) {
                        if ($rule->max_occupancy_percentage === null || $dailyOccupancyRate <= $rule->max_occupancy_percentage) {
                            $isApplicable = true;
                        }
                    }
                }

                if ($isApplicable) {
                    $adjustment = 0;
                    if ($rule->adjustment_type === 'percentage') {
                        $adjustment = (int) ($baseRate * ($rule->adjustment_value / 100));
                    } else { 
                        $adjustment = (int) $rule->adjustment_value;
                    }
                    
                    $dailyRate += $adjustment;
                    if ($dailyRate < 0) $dailyRate = 0;

                    $appliedRules[] = [
                        'name' => $rule->name,
                        'adjustment' => $adjustment
                    ];
                }
            }

            $finalTotal += $dailyRate;
            $breakdown[] = [
                'date' => $date->format('Y-m-d'),
                'base' => $baseRate,
                'final' => $dailyRate,
                'rules' => $appliedRules
            ];
        }

        return [
            'nights' => $nights,
            'original_total' => $originalTotal,
            'final_total' => $finalTotal,
            'breakdown' => $breakdown,
            'has_adjustments' => $finalTotal !== $originalTotal
        ];
    }

    /**
     * Calculate upsell price with BIGINT precision.
     */
    public function calculateUpsellPrice(\App\Models\UpsellItem $item, int $quantity, int $nights): int
    {
        $price = (int) $item->price;

        if ($item->pricing_type === 'per_night') {
            return $price * $quantity * $nights;
        } else {
            // 'once' or 'per_person' (assuming quantity accounts for persons)
            return $price * $quantity;
        }
    }
}
