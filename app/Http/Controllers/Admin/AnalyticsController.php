<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Analytics\AnalyticsService;
use Carbon\Carbon;
use App\Models\Hotel;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }

    public function index(Request $request)
    {
        // 1. Priority: Impersonation Session
        // 2. Secondary: Current Tenant (Subdomain)
        // 3. Tertiary: User's Own Hotel
        $hotelId = session('impersonating_hotel') 
            ?? (app()->bound('tenant') ? app('tenant')->id : Auth::user()->hotel_id);

        if (!$hotelId) {
            if (Auth::user()->hasRole('Super Admin')) {
                return view('admin.analytics.select_hotel', [
                    'message' => 'Please select a hotel from the Super Admin dashboard or impersonate a hotel to view its specific analytics.'
                ]);
            }
            return redirect()->route('admin.dashboard')->with('error', __('common.unable_to_determine_hotel_context'));
        }

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : now();

        $metrics = $this->analytics->getDashboardStats($hotelId, $startDate, $endDate);
        $insights = $this->analytics->generateInsights($hotelId);
        $guestAnalysis = $this->analytics->getGuestAnalysis($hotelId);
        
        $hotel = Hotel::find($hotelId);
        $branchComparison = $this->analytics->getBranchComparison($hotel);

        // Prepare chart data
        $labels = array_column($metrics, 'date');
        $revenueData = array_column($metrics, 'total_revenue');
        $restaurantData = array_column($metrics, 'restaurant_revenue');
        $occupancyData = array_column($metrics, 'occupancy_rate');
        $revparData = array_column($metrics, 'revpar');

        // Current summary
        $avgOccupancy = count($metrics) > 0 ? array_sum($occupancyData) / count($metrics) : 0;
        $totalRev = array_sum($revenueData);
        $avgRevpar = count($metrics) > 0 ? array_sum($revparData) / count($metrics) : 0;

        return view('admin.analytics.index', compact(
            'metrics', 'insights', 'labels', 'revenueData', 'restaurantData', 'occupancyData', 
            'avgOccupancy', 'totalRev', 'avgRevpar', 'startDate', 'endDate',
            'guestAnalysis', 'branchComparison'
        ));
    }

    public function export(Request $request)
    {
        $hotelId = session('impersonating_hotel') ?? Auth::user()->hotel_id;
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $type = $request->type ?? 'excel';

        $data = $this->analytics->getDashboardStats($hotelId, $start, $end);

        if ($type === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\AnalyticsExport($data), 
                "hotel-analytics-{$start->format('Y-m-d')}-to-{$end->format('Y-m-d')}.xlsx"
            );
        }

        // PDF Logic (Simplified)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.analytics.export_pdf', compact('data', 'start', 'end'));
        return $pdf->download("hotel-analytics-report.pdf");
    }
}
