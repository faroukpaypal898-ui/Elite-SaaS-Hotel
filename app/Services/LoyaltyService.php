<?php

namespace App\Services;

use App\Models\User;
use App\Models\Booking;
use App\Models\LoyaltyTransaction;
use Illuminate\Support\Facades\DB;

class LoyaltyService
{
    /**
     * Award points to a guest based on a completed booking.
     * Tiered Multipliers:
     * - Bronze: 1.0x
     * - Silver: 1.2x
     * - Gold: 1.5x
     * - Platinum: 2.0x
     */
    public function awardPoints(Booking $booking)
    {
        if ($booking->status !== 'completed') return;

        $user = $booking->user;
        if (!$user) return;
        
        $tier = strtolower($user->loyalty_tier ?? 'bronze');
        
        $multiplier = match($tier) {
            'silver'   => 1.2,
            'gold'     => 1.5,
            'platinum' => 2.0,
            default    => 1.0, // bronze
        };

        $basePoints = floor($booking->total_amount); // Task says 1 USD = 10 points
        $finalPoints = floor($basePoints * 10 * $multiplier);

        if ($finalPoints <= 0) return;

        DB::transaction(function () use ($user, $booking, $finalPoints) {
            // 1. Update user balance and lifetime total
            $user->increment('loyalty_points_balance', $finalPoints);
            $user->increment('loyalty_points_total_earned', $finalPoints);

            // 2. Check for Tier Upgrade
            $this->checkTierUpgrade($user);

            // 3. Record transaction
            LoyaltyTransaction::create([
                'user_id'     => $user->id,
                'hotel_id'    => $booking->hotel_id,
                'booking_id'  => $booking->id,
                'points'      => $finalPoints,
                'type'        => 'earn',
                'description' => "Earned {$finalPoints} points (Tier: " . ucfirst($user->loyalty_tier) . ") from booking #{$booking->booking_number}",
            ]);

            // 4. Notify User
            try {
                $user->notify(new \App\Notifications\LoyaltyPointsEarnedNotification(
                    $finalPoints, 
                    $user->loyalty_points_balance,
                    $booking->hotel->name ?? 'our hotel'
                ));
            } catch (\Exception $e) {
                \Log::warning("Could not send loyalty notification: " . $e->getMessage());
            }
        });
    }

    /**
     * Determine if a user qualifies for a tier upgrade.
     */
    private function checkTierUpgrade(User $user)
    {
        $total = $user->loyalty_points_total_earned;
        $newTier = 'bronze';

        if ($total >= 10000) {
            $newTier = 'platinum';
        } elseif ($total >= 5000) {
            $newTier = 'gold';
        } elseif ($total >= 2000) {
            $newTier = 'silver';
        }

        if (strtolower($user->loyalty_tier ?? 'bronze') !== $newTier) {
            $oldTier = $user->loyalty_tier;
            $user->update(['loyalty_tier' => $newTier]);
            
            // Notify about upgrade
            try {
                $user->notify(new \App\Notifications\LoyaltyTierUpgradedNotification($newTier, $oldTier));
            } catch (\Exception $e) {
                \Log::warning("Could not send tier upgrade notification: " . $e->getMessage());
            }
        }
    }

    /**
     * Redeem points for a discount.
     * Example: 100 points = $5 discount.
     */
    public function redeemPoints(User $user, $pointsToRedeem, Booking $booking = null)
    {
        if ($user->loyalty_points_balance < $pointsToRedeem) {
            throw new \Exception("Insufficient points balance.");
        }

        $monetaryValue = ($pointsToRedeem / 100); // 100 points = 1 USD discount

        DB::transaction(function () use ($user, $pointsToRedeem, $monetaryValue, $booking) {
            $user->decrement('loyalty_points_balance', $pointsToRedeem);

            LoyaltyTransaction::create([
                'user_id'     => $user->id,
                'hotel_id'    => $booking?->hotel_id ?? $user->hotel_id,
                'booking_id'  => $booking?->id,
                'points'      => -$pointsToRedeem,
                'type'        => 'redeem',
                'description' => "Redeemed {$pointsToRedeem} points for a discount of $" . number_format($monetaryValue, 2),
            ]);
        });

        return $monetaryValue;
    }
}
