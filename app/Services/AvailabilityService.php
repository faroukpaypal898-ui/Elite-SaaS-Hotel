<?php

namespace App\Services;

use App\Models\RoomVariant;
use App\Models\Booking;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    /**
     * Check if a specific room variant is available for a given stay period.
     * ⚠️  This is a READ-ONLY check — subject to race conditions if used alone.
     *      For atomic booking creation, use lockAndBook() instead.
     */
    public function isAvailable(RoomVariant $variant, string $checkIn, string $checkOut): bool
    {
        return !$this->hasConflict($variant->id, $checkIn, $checkOut);
    }

    /**
     * ✅ RACE-CONDITION-SAFE atomic booking operation.
     *
     * Uses DB transaction + SELECT FOR UPDATE to lock the variant row,
     * preventing two simultaneous requests from double-booking the same room.
     *
     * @param  int      $variantId
     * @param  string   $checkIn   Y-m-d
     * @param  string   $checkOut  Y-m-d
     * @param  Closure  $callback  Receives the locked RoomVariant, must return the created Booking
     * @return Booking|null        Returns null when the room is no longer available
     */
    public function lockAndBook(int $variantId, string $checkIn, string $checkOut, Closure $callback): ?Booking
    {
        return DB::transaction(function () use ($variantId, $checkIn, $checkOut, $callback) {

            // 1. Lock the variant row — any concurrent request will wait here
            $variant = RoomVariant::lockForUpdate()->findOrFail($variantId);

            // 2. Re-check availability INSIDE the lock — the true atomic gate
            if ($this->hasConflict($variantId, $checkIn, $checkOut, lockForUpdate: true)) {
                return null; // Room taken — caller should redirect with error
            }

            // 3. Delegate booking creation to the caller
            return $callback($variant);
        });
    }

    /**
     * ✅ RACE-CONDITION-SAFE atomic operation for MULTIPLE rooms.
     */
    public function lockAndBookMultiple(array $variantQuantities, string $checkIn, string $checkOut, Closure $callback): ?array
    {
        // $variantQuantities format: [ variantId => quantity ]
        return DB::transaction(function () use ($variantQuantities, $checkIn, $checkOut, $callback) {
            $variantIds = array_keys($variantQuantities);
            sort($variantIds); // sort to prevent deadlocks
            
            $lockedVariants = collect();
            foreach ($variantIds as $variantId) {
                $quantity = $variantQuantities[$variantId];
                
                $variant = RoomVariant::lockForUpdate()->find($variantId);
                if (!$variant) {
                    return null;
                }

                if ($this->hasConflict($variantId, $checkIn, $checkOut, lockForUpdate: true, quantity: $quantity)) {
                    return null; // Room taken
                }
                
                for ($i = 0; $i < $quantity; $i++) {
                    $lockedVariants->push($variant);
                }
            }

            return $callback($lockedVariants);
        });
    }

    /**
     * Get IDs of available room variants for a given stay and hotel.
     * Used for the search/listing page — no locking needed here (read-only).
     */
    public function getAvailableVariantIds(int $hotelId, string $checkIn, string $checkOut, ?int $branchId = null): array
    {
        $query = RoomVariant::where('hotel_id', $hotelId)
            ->where('status', 1)
            ->whereHas('room', function($q) use ($branchId) {
                $q->whereNotIn('operational_status', ['out_of_order']); // only exclude permanently out of order
                if ($branchId) {
                    $q->where('branch_id', $branchId);
                }
            });

        $allVariants = $query->get();

        $availableIds = [];

        foreach ($allVariants as $variant) {
            if (!$this->hasConflict($variant->id, $checkIn, $checkOut)) {
                $availableIds[] = $variant->id;
            }
        }

        return $availableIds;
    }

    /**
     * Core conflict-detection query.
     * Overlap logic: (StartA < EndB) AND (EndA > StartB)
     *
     * @param  bool $lockForUpdate  Set to true when called inside a DB transaction lock
     */
    private function hasConflict(
        int    $variantId,
        string $checkIn,
        string $checkOut,
        bool   $lockForUpdate = false,
        int    $quantity = 1
    ): bool {
        $variant = RoomVariant::with('room')->find($variantId);
        if (!$variant) return true;

        $checkInDate  = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);

        // Only block if room is out of order or in maintenance AND the check-in is today or very soon
        if ($variant->room && in_array($variant->room->operational_status, ['out_of_order', 'maintenance'])) {
            if ($checkInDate->isToday() || $checkInDate->isPast()) {
                return true; 
            }
        }

        $query = Booking::where('room_variant_id', $variantId)
            ->whereNotIn('status', ['cancelled', 'rejected', 'no-show'])
            ->where(function ($q) use ($checkInDate, $checkOutDate) {
                $q->where('check_in', '<', $checkOutDate->format('Y-m-d'))
                  ->where('check_out', '>', $checkInDate->format('Y-m-d'));
            });

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $bookings = $query->get();

        $overbookingTolerance = \App\Models\Setting::withoutGlobalScope('tenant')
            ->where('hotel_id', $variant->hotel_id)
            ->where('key', 'overbooking_tolerance')
            ->value('value') ?? 0;
            
        $allowedCapacity = floor($variant->total_inventory * (1 + ($overbookingTolerance / 100)));

        $period = \Carbon\CarbonPeriod::create($checkInDate, $checkOutDate->copy()->subDay());
        foreach ($period as $date) {
            $dateString = $date->format('Y-m-d');
            $activeCount = 0;
            foreach ($bookings as $booking) {
                if ($booking->check_in <= $dateString && $booking->check_out > $dateString) {
                    $activeCount++;
                }
            }
            if (($activeCount + $quantity) > $allowedCapacity) {
                return true; // Conflict found on this day
            }
        }

        return false;
    }
}
