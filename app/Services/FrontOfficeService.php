<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Enums\RoomStatus;
use App\Services\Analytics\KpiService;
use Carbon\Carbon;

class FrontOfficeService
{
    public function __construct(protected KpiService $kpiService) {}

    public function getDashboardStats(int $hotelId, ?int $branchId = null)
    {
        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now();

        // 1. Core KPIs (Occupancy, ADR)
        $kpis = $this->kpiService->getDailyKpis($hotelId, $today);

        // 2. Operational Counts
        $arrivals = Booking::where('hotel_id', $hotelId)
            ->whereDate('check_in', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        $departures = Booking::where('hotel_id', $hotelId)
            ->whereDate('check_out', $today)
            ->where('status', 'checked_in')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        $inHouse = Booking::where('hotel_id', $hotelId)
            ->where('status', 'checked_in')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        $availableRooms = Room::where('hotel_id', $hotelId)
            ->where('pms_status', RoomStatus::VACANT_CLEAN->value)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();

        // 3. VIP Arrivals
        $vips = Booking::with('user')
            ->where('hotel_id', $hotelId)
            ->whereDate('check_in', $today)
            ->whereHas('user', fn($q) => $q->whereIn('loyalty_tier', ['gold', 'platinum']))
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        // 4. Alerts
        $alerts = $this->generateAlerts($hotelId, $branchId);

        // 5. Advanced Industry KPIs
        // Upsell Conversion Rate
        $totalBookingsThisMonth = Booking::where('hotel_id', $hotelId)
            ->whereMonth('created_at', $now->month)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->count();
            
        $upsoldBookingsThisMonth = \Illuminate\Support\Facades\DB::table('booking_upsells')
            ->join('bookings', 'booking_upsells.booking_id', '=', 'bookings.id')
            ->where('bookings.hotel_id', $hotelId)
            ->whereMonth('booking_upsells.created_at', $now->month)
            ->when($branchId, fn($q) => $q->where('bookings.branch_id', $branchId))
            ->distinct('booking_upsells.booking_id')
            ->count();
            
        $upsellConversion = $totalBookingsThisMonth > 0 ? round(($upsoldBookingsThisMonth / $totalBookingsThisMonth) * 100, 1) : 0;

        // Average Response Time (Service Requests)
        $resolvedRequests = \App\Models\ServiceRequest::where('hotel_id', $hotelId)
            ->whereIn('status', ['resolved', 'closed', 'completed'])
            ->whereDate('updated_at', $today)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();
            
        $totalMinutes = 0;
        foreach ($resolvedRequests as $req) {
            $totalMinutes += $req->created_at->diffInMinutes($req->updated_at);
        }
        $avgResponseTime = $resolvedRequests->count() > 0 ? round($totalMinutes / $resolvedRequests->count()) : 0;

        // CSAT Score (Simulated for demonstration until feedback module is built)
        $csat = 94.5;

        return [
            'counts' => [
                'arrivals'   => $arrivals,
                'departures' => $departures,
                'inHouse'    => $inHouse,
                'available'  => $availableRooms,
            ],
            'kpis' => [
                'occupancy' => $kpis['occupancy_rate'] ?? 0,
                'adr'       => $kpis['adr'] ?? 0,
                'upsell_conversion' => $upsellConversion,
                'avg_response_time' => $avgResponseTime,
                'csat' => $csat,
            ],
            'vips'   => $vips,
            'alerts' => $alerts
        ];
    }

    protected function generateAlerts(int $hotelId, ?int $branchId = null)
    {
        $alerts = [];
        $now = Carbon::now();
        $today = $now->format('Y-m-d');

        // Alert: Overdue Departures
        $overdue = Booking::with('user', 'room')
            ->where('hotel_id', $hotelId)
            ->where('status', 'checked_in')
            ->whereDate('check_out', '<', $today)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        foreach ($overdue as $b) {
            $alerts[] = [
                'type'     => 'danger',
                'title'    => 'Delayed Checkout',
                'message'  => "Guest {$b->user->name} (#{$b->booking_number}) was due to checkout on {$b->check_out}.",
                'icon'     => 'fa-clock-rotate-left',
                'priority' => 'high'
            ];
        }

        // Alert: Dirty Occupied Rooms (Priority for Housekeeping)
        $dirtyOccupied = Room::where('hotel_id', $hotelId)
            ->where('pms_status', RoomStatus::OCCUPIED_DIRTY->value)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        foreach ($dirtyOccupied as $r) {
            $alerts[] = [
                'type'     => 'warning',
                'title'    => 'Cleaning Required',
                'message'  => "Room {$r->name} is occupied and dirty. Immediate cleaning suggested.",
                'icon'     => 'fa-broom',
                'priority' => 'medium'
            ];
        }

        // Alert: Maintenance Blocking Room
        $maintenance = Room::where('hotel_id', $hotelId)
            ->where('pms_status', RoomStatus::MAINTENANCE->value)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        foreach ($maintenance as $r) {
            $alerts[] = [
                'type'     => 'info',
                'title'    => 'Maintenance Block',
                'message'  => "Room {$r->name} is currently under maintenance.",
                'icon'     => 'fa-tools',
                'priority' => 'low'
            ];
        }

        return $alerts;
    }
}
