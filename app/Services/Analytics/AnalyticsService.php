<?php

namespace App\Services\Analytics;

use App\Models\Hotel;
use App\Models\Booking;
use App\Models\DailyMetric;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Calculate and store metrics for a specific date and hotel.
     */
    public function calculateDailyMetrics(Hotel $hotel, Carbon $date): DailyMetric
    {
        // 1. Get Room Stats
        $totalRooms = $hotel->rooms()->count();
        
        // 2. Get Bookings for this date (confirmed and staying on this night)
        $bookings = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'confirmed')
            ->whereDate('check_in', '<=', $date)
            ->whereDate('check_out', '>', $date)
            ->get();

        $roomsSold = $bookings->count();
        $roomRevenue = $bookings->sum('total_price') / max(1, $bookings->avg('los') ?: 1); // Approximation of daily rate

        // 3. Get Restaurant Revenue for this date
        $restaurantRevenue = \App\Models\RestaurantOrder::where('hotel_id', $hotel->id)
            ->whereDate('created_at', $date)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        // 4. Calculate Hospitality Metrics
        $occupancyRate = $totalRooms > 0 ? ($roomsSold / $totalRooms) * 100 : 0;
        $adr = $roomsSold > 0 ? $roomRevenue / $roomsSold : 0;
        $revpar = $totalRooms > 0 ? $roomRevenue / $totalRooms : 0;

        // 5. Persistence (Update or Create)
        return DailyMetric::updateOrCreate(
            [
                'hotel_id' => $hotel->id,
                'date' => $date->toDateString(),
            ],
            [
                'total_revenue' => $roomRevenue + $restaurantRevenue,
                'restaurant_revenue' => $restaurantRevenue,
                'rooms_sold' => $roomsSold,
                'available_rooms' => $totalRooms,
                'revpar' => $revpar,
                'adr' => $adr,
                'occupancy_rate' => $occupancyRate,
            ]
        );
    }

    /**
     * Get aggregated data for charts.
     */
    public function getDashboardStats(int $hotelId, Carbon $start, Carbon $end): array
    {
        return DailyMetric::where('hotel_id', $hotelId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    public function getGuestAnalysis(int $hotelId): array
    {
        $topCountries = Booking::where('hotel_id', $hotelId)
            ->select('country', DB::raw('count(*) as count'))
            ->groupBy('country')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $avgLos = Booking::where('hotel_id', $hotelId)
            ->where('status', 'completed')
            ->avg(DB::raw('DATEDIFF(check_out, check_in)')) ?: 0;

        return [
            'top_countries' => $topCountries,
            'avg_los' => round($avgLos, 1)
        ];
    }

    public function getBranchComparison(Hotel $hotel): array
    {
        return $hotel->branches()->withCount(['rooms', 'bookings'])->get()->map(function($branch) {
            $revenue = Booking::where('branch_id', $branch->id)->where('payment_status', 'paid')->sum('total_amount');
            return [
                'name' => $branch->name,
                'rooms' => $branch->rooms_count,
                'bookings' => $branch->bookings_count,
                'revenue' => $revenue
            ];
        })->toArray();
    }

    /**
     * Generate Smart Insights based on historical performance.
     */
    public function generateInsights(int $hotelId): array
    {
        $insights = [];
        
        // Database-agnostic day of week
        $driver = DB::getDriverName();
        $daySql = $driver === 'sqlite' ? "(strftime('%w', date) + 1)" : "DAYOFWEEK(date)";

        $dayStats = DailyMetric::where('hotel_id', $hotelId)
            ->select(DB::raw("$daySql as day"), DB::raw('AVG(occupancy_rate) as avg_occ'))
            ->groupBy('day')
            ->get();

        $lowestDay = $dayStats->sortBy('avg_occ')->first();
        if ($lowestDay) {
            $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            $dayIndex = (int)$lowestDay->day;
            $dayName = $dayNames[$dayIndex - 1] ?? 'Mid-week';
            
            $insights[] = [
                'type' => 'warning',
                'title' => 'Low Performance Day',
                'text' => "Your average occupancy on {$dayName} is " . round($lowestDay->avg_occ, 1) . "%. Consider a 'Stay & Dine' package to boost mid-week sales."
            ];
        }

        // Restaurant vs Room Revenue Insight
        $stats = DailyMetric::where('hotel_id', $hotelId)->orderBy('date', 'desc')->limit(30)->get();
        if ($stats->count() > 0) {
            $totalRev = $stats->sum('total_revenue');
            $restRev = $stats->sum('restaurant_revenue');
            $ratio = $totalRev > 0 ? ($restRev / $totalRev) * 100 : 0;

            if ($ratio < 10) {
                $insights[] = [
                    'type' => 'info',
                    'title' => 'Upsell Opportunity',
                    'text' => "Restaurant revenue is only " . round($ratio, 1) . "% of total. Promoting room service menus could significantly increase RevPAR."
                ];
            }
        }

        return $insights;
    }
}
