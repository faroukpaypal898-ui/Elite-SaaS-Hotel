<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class PlatformAnalyticsController extends Controller
{
    public function index()
    {
        $months = collect(range(11, 0))->map(fn($i) => now()->subMonths($i));

        // Monthly platform revenue (last 12 months)
        $revenueChart = $months->map(function ($month) {
            return [
                'label'  => $month->format('M Y'),
                'value'  => Booking::where('payment_status', 'paid')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('total_amount'),
            ];
        });

        // Monthly bookings trend
        $bookingsChart = $months->map(function ($month) {
            return [
                'label' => $month->format('M Y'),
                'value' => Booking::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->count(),
            ];
        });

        // Hotel growth (new hotels per month)
        $hotelGrowthChart = $months->map(function ($month) {
            return [
                'label' => $month->format('M Y'),
                'value' => Hotel::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->count(),
            ];
        });

        // Subscription distribution by plan
        $subscriptionDistribution = DB::table('hotels')
            ->select(
                DB::raw('COALESCE(subscription_plans.name, "Free/Manual") as plan_name'),
                DB::raw('COUNT(hotels.id) as hotel_count')
            )
            ->leftJoin('subscription_plans', 'hotels.subscription_plan_id', '=', 'subscription_plans.id')
            ->groupBy('plan_name')
            ->get();

        // Revenue per hotel (for bar chart)
        $hotelRevenueChart = Hotel::select('hotels.name', DB::raw('COALESCE(SUM(bookings.total_amount),0) as revenue'))
            ->leftJoin('bookings', function ($join) {
                $join->on('bookings.hotel_id', '=', 'hotels.id')
                     ->where('bookings.payment_status', 'paid');
            })
            ->groupBy('hotels.id', 'hotels.name')
            ->orderByDesc('revenue')
            ->limit(8)
            ->get();

        return view('admin.superadmin.analytics', compact(
            'revenueChart', 'bookingsChart', 'hotelGrowthChart',
            'subscriptionDistribution', 'hotelRevenueChart'
        ));
    }
}
