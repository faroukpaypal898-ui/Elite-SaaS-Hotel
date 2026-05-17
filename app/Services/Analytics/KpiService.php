<?php

namespace App\Services\Analytics;

use App\Models\Hotel;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

/**
 * KpiService — Computes core hospitality metrics.
 */
class KpiService
{
    /**
     * Calculate Occupancy Rate for a specific date.
     * Formula: (Occupied Rooms / Total Operational Rooms) * 100
     */
    public function occupancyRate(Hotel $hotel, string $date): float
    {
        $totalRooms = Room::where('hotel_id', $hotel->id)
            ->where('operational_status', '!=', 'out_of_order')
            ->count();

        if ($totalRooms === 0) return 0.0;

        $occupiedRooms = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'checked_in')
            ->whereDate('check_in', '<=', $date)
            ->whereDate('check_out', '>', $date)
            ->count();

        return ($occupiedRooms / $totalRooms) * 100;
    }

    /**
     * Calculate Average Daily Rate (ADR) for a specific date.
     * Formula: Total Room Revenue / Number of Rooms Sold
     */
    public function adr(Hotel $hotel, string $date): float
    {
        $dayBookings = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'checked_in')
            ->whereDate('check_in', '<=', $date)
            ->whereDate('check_out', '>', $date)
            ->get();

        $roomsSold = $dayBookings->count();
        if ($roomsSold === 0) return 0.0;

        $dailyRevenue = $dayBookings->sum(function($booking) {
            // Simple daily rate derivation if not stored per-night
            $nights = Carbon::parse($booking->check_in)->diffInDays($booking->check_out) ?: 1;
            return $booking->total_amount / $nights;
        });

        return $dailyRevenue / $roomsSold;
    }

    /**
     * Calculate Revenue Per Available Room (RevPAR).
     * Formula: ADR * Occupancy Rate / 100
     */
    public function revpar(Hotel $hotel, string $date): float
    {
        $adr = $this->adr($hotel, $date);
        $occupancy = $this->occupancyRate($hotel, $date);

        return ($adr * $occupancy) / 100;
    }

    /**
     * Get a bundle of all core KPIs for a specific date.
     */
    public function getDailyKpis(int|Hotel $hotel, string $date): array
    {
        if (is_int($hotel)) {
            $hotel = Hotel::find($hotel);
        }

        return [
            'occupancy_rate' => $this->occupancyRate($hotel, $date),
            'adr'            => $this->adr($hotel, $date),
            'revpar'         => $this->revpar($hotel, $date),
        ];
    }

    /**
     * Calculate Gross Operating Profit (GOP).
     * Formula: Total Revenue - Total Operating Expenses
     */
    public function gop(Hotel $hotel, $startDate, $endDate): float
    {
        $revenue = \App\Models\LedgerEntry::whereHas('journalEntry', function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            })->whereHas('account', function($q) {
                $q->where('type', 'income');
            })->sum('amount') / 100;

        $expenses = \App\Models\LedgerEntry::whereHas('journalEntry', function($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            })->whereHas('account', function($q) {
                $q->where('type', 'expense');
            })->sum('amount') / 100;

        return $revenue - $expenses;
    }

    /**
     * Calculate Current Ratio.
     * Formula: Current Assets / Current Liabilities
     */
    public function currentRatio(Hotel $hotel): float
    {
        $assets = \App\Models\Account::where('hotel_id', $hotel->id)
            ->where('type', 'asset')
            ->get()
            ->sum(function($account) {
                $debits = $account->ledgerEntries()->where('direction', 'debit')->sum('amount');
                $credits = $account->ledgerEntries()->where('direction', 'credit')->sum('amount');
                return ($debits - $credits);
            }) / 100;

        $liabilities = \App\Models\Account::where('hotel_id', $hotel->id)
            ->where('type', 'liability')
            ->get()
            ->sum(function($account) {
                $debits = $account->ledgerEntries()->where('direction', 'debit')->sum('amount');
                $credits = $account->ledgerEntries()->where('direction', 'credit')->sum('amount');
                return ($credits - $debits);
            }) / 100;

        return $liabilities > 0 ? $assets / $liabilities : $assets;
    }

    /**
     * Days Sales Outstanding (DSO).
     * Formula: (Accounts Receivable / Total Credit Sales) * Period Days
     */
    public function dso(Hotel $hotel, int $days = 30): float
    {
        $arAccount = \App\Models\Account::where('hotel_id', $hotel->id)->where('code', '1200')->first();
        if (!$arAccount) return 0.0;

        $arBalance = ($arAccount->ledgerEntries()->where('direction', 'debit')->sum('amount') - 
                      $arAccount->ledgerEntries()->where('direction', 'credit')->sum('amount')) / 100;

        $creditSales = \App\Models\LedgerEntry::whereHas('journalEntry', function($q) use ($days) {
                $q->where('date', '>=', now()->subDays($days));
            })->whereHas('account', function($q) {
                $q->where('type', 'income');
            })->sum('amount') / 100;

        return $creditSales > 0 ? ($arBalance / $creditSales) * $days : 0.0;
    }

    /**
     * Average Length of Stay (ALOS).
     * Formula: Total Room Nights / Total Bookings
     */
    public function alos(Hotel $hotel, $startDate, $endDate): float
    {
        $cacheKey = "hotel_{$hotel->id}_alos_{$startDate}_{$endDate}";
        
        return \Cache::remember($cacheKey, 3600, function() use ($hotel, $startDate, $endDate) {
            $bookings = Booking::where('hotel_id', $hotel->id)
                ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
                ->whereBetween('check_in', [$startDate, $endDate]);

            $count = $bookings->count();
            if ($count === 0) return 0.0;

            $totalNights = $bookings->get()->sum(function($b) {
                return \Carbon\Carbon::parse($b->check_in)->diffInDays($b->check_out) ?: 1;
            });

            return round($totalNights / $count, 2);
        });
    }

    /**
     * Revenue breakdown by source (Direct, OTA, etc.).
     */
    public function revenueBySource(Hotel $hotel, $startDate, $endDate): array
    {
        $cacheKey = "hotel_{$hotel->id}_rev_source_{$startDate}_{$endDate}";

        return \Cache::remember($cacheKey, 3600, function() use ($hotel, $startDate, $endDate) {
            $data = Booking::where('hotel_id', $hotel->id)
                ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
                ->whereBetween('created_at', [$startDate, $endDate])
                ->select('source', \DB::raw('SUM(total_amount) as total'))
                ->groupBy('source')
                ->get();

            $sources = ['direct' => 0, 'ota' => 0, 'corporate' => 0, 'walk_in' => 0];
            foreach ($data as $item) {
                $src = $item->source ?: 'direct';
                $src = str_replace('-', '_', $src); // Normalize walk-in to walk_in
                if (array_key_exists($src, $sources)) {
                    $sources[$src] += $item->total;
                } else {
                    $sources['ota'] += $item->total;
                }
            }
            return $sources;
        });
    }

    /**
     * Booking Pace (Current Month vs Previous Month).
     */
    public function bookingPace(Hotel $hotel): array
    {
        $cacheKey = "hotel_{$hotel->id}_booking_pace";

        return \Cache::remember($cacheKey, 1800, function() use ($hotel) {
            $currentMonth = Booking::where('hotel_id', $hotel->id)
                ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            $prevMonth = Booking::where('hotel_id', $hotel->id)
                ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
                ->whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count();

            $growth = $prevMonth > 0 ? (($currentMonth - $prevMonth) / $prevMonth) * 100 : 100;

            return [
                'current' => $currentMonth,
                'previous' => $prevMonth,
                'growth' => round($growth, 2)
            ];
        });
    }
}
