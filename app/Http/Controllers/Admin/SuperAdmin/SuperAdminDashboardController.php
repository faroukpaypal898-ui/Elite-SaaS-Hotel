<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        // Platform-wide KPIs
        $totalHotels      = Hotel::count();
        $activeHotels     = Hotel::where('is_active', true)->count();
        $currencyService = app(\App\Services\CurrencyService::class);
        
        $totalRevenue = 0;
        Booking::where('payment_status', 'paid')->chunk(500, function ($bookings) use ($currencyService, &$totalRevenue) {
            foreach ($bookings as $booking) {
                $totalRevenue += $currencyService->convert($booking->base_amount, $booking->currency_code, 'USD');
            }
        });

        $totalBookings    = Booking::count();
        $newHotelsMonth   = Hotel::whereMonth('created_at', now()->month)
                                  ->whereYear('created_at', now()->year)
                                  ->count();
        
        $revenueThisMonth = 0;
        Booking::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->chunk(500, function ($bookings) use ($currencyService, &$revenueThisMonth) {
                foreach ($bookings as $booking) {
                    $revenueThisMonth += $currencyService->convert($booking->base_amount, $booking->currency_code, 'USD');
                }
            });

        // Trial expiry warnings (hotels on trial)
        $trialHotels = Hotel::where('subscription_status', 'trial')
                             ->with('subscriptionPlan')
                             ->get();

        // Top 5 hotels by revenue
        $topHotelsRaw = DB::table('hotels')
            ->select('hotels.id', 'hotels.name', 'hotels.subdomain', 'hotels.subscription_plan_id')
            ->where('hotels.is_active', true)
            ->get();
            
        $hotelRevenues = [];
        foreach($topHotelsRaw as $h) {
            $hRevenue = 0;
            Booking::where('hotel_id', $h->id)->where('payment_status', 'paid')->chunk(500, function($bookings) use ($currencyService, &$hRevenue) {
                foreach($bookings as $b) {
                    $hRevenue += $currencyService->convert($b->base_amount, $b->currency_code, 'USD');
                }
            });
            $hotelRevenues[$h->id] = $hRevenue;
        }
        
        $topHotels = Hotel::with('subscriptionPlan')->whereIn('id', array_keys($hotelRevenues))->get()->map(function($hotel) use ($hotelRevenues) {
            $hotel->revenue_usd = $hotelRevenues[$hotel->id] ?? 0;
            return $hotel;
        })->sortByDesc('revenue_usd')->take(5)->values();

        // Recent 5 hotels
        $recentHotels = Hotel::with('subscriptionPlan')
                              ->latest()
                              ->limit(5)
                              ->get();

        // Suspended hotels
        $suspendedHotels = Hotel::where('subscription_status', 'suspended')->count();

        // Platform total staff (users with hotel_id)
        $totalStaff = User::whereNotNull('hotel_id')->count();

        // --- PHASE 4: Advanced Analytics (12-Month Horizon) ---
        $chartMonths = [];
        $revenueData = [];
        $hotelGrowthData = [];
        $activityData = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartMonths[] = $month->format('M');

            // Platform Revenue (Booking based)
            $rev = 0;
            Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->chunk(500, function ($bookings) use ($currencyService, &$rev) {
                    foreach ($bookings as $booking) {
                        $rev += $currencyService->convert($booking->base_amount, $booking->currency_code, 'USD');
                    }
                });
            $revenueData[] = (float)$rev;

            // Platform Growth (New Hotels)
            $growth = Hotel::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $hotelGrowthData[] = $growth;

            // Platform Pulse (Activity Volume)
            $pulse = \App\Models\ActivityLog::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $activityData[] = $pulse;
        }

        // Subscription distribution
        $planStats = \App\Models\SubscriptionPlan::withCount('hotels')->get();
        $planLabels = $planStats->pluck('name')->toArray();
        $planCounts = $planStats->pluck('hotels_count')->toArray();

        // --- PHASE 7: Growth Intelligence ---
        // 1. MoM Growth (Hotels)
        $prevHotelsMonth = Hotel::whereMonth('created_at', now()->subMonth()->month)
                                 ->whereYear('created_at', now()->subMonth()->year)
                                 ->count();
        $momHotelGrowth = $prevHotelsMonth > 0 ? (($newHotelsMonth - $prevHotelsMonth) / $prevHotelsMonth) * 100 : 0;

        // 2. Churn Rate (Percentage of inactive hotels)
        $churnRate = $totalHotels > 0 ? (Hotel::where('is_active', false)->count() / $totalHotels) * 100 : 0;

        // 3. Lifetime Value (Average revenue per hotel)
        $ltv = $totalHotels > 0 ? ($totalRevenue / $totalHotels) : 0;

        // 4. Map Data (Geographical fleet)
        $mapHotels = Hotel::select('id', 'name', 'latitude', 'longitude', 'subscription_status', 'city')
                           ->whereNotNull('latitude')
                           ->whereNotNull('longitude')
                           ->get();

        // 5. Revenue Forecast (Next Month Projection)
        // Simple 3-month moving average * growth factor
        $last3MonthsRev = [];
        for($j=1; $j<=3; $j++) {
            $mRev = 0;
            Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->subMonths($j)->month)
                ->whereYear('created_at', now()->subMonths($j)->year)
                ->chunk(500, function($bookings) use ($currencyService, &$mRev) {
                    foreach($bookings as $booking) {
                        $mRev += $currencyService->convert($booking->base_amount, $booking->currency_code, 'USD');
                    }
                });
            $last3MonthsRev[] = $mRev;
        }
        $avgRev = count(array_filter($last3MonthsRev)) > 0 ? array_sum($last3MonthsRev) / count($last3MonthsRev) : $revenueThisMonth;
        $forecastRevenue = $avgRev * 1.1; // Predicting 10% growth

        return view('admin.superadmin.dashboard', compact(
            'totalHotels', 'activeHotels', 'totalRevenue', 'totalBookings',
            'newHotelsMonth', 'revenueThisMonth', 'trialHotels', 'topHotels',
            'recentHotels', 'suspendedHotels', 'totalStaff',
            'chartMonths', 'revenueData', 'hotelGrowthData', 'activityData', 'planLabels', 'planCounts',
            'momHotelGrowth', 'churnRate', 'ltv', 'mapHotels', 'forecastRevenue'
        ));
    }
}
