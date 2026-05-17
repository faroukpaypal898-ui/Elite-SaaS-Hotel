<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use App\Models\RoomVariant;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(\App\Services\Analytics\KpiService $kpiService)
    {
        $user = auth()->user();

        if ($user->hasRole('Accountant')) {
            $hotel = $user->hotel_id ? \App\Models\Hotel::find($user->hotel_id) : null;
            $subdomain = $hotel ? $hotel->subdomain : request()->route('subdomain', 'marinavista');
            return redirect()->route('admin.finance.dashboard', ['subdomain' => $subdomain]);
        }

        if ($user->hasRole('HR Manager')) {
            return $this->hrManagerDashboard();
        }

        if ($user->department_id) {
            $department = DB::table('departments')->find($user->department_id);
            if ($department) {
                $slug = $department->slug;
                // Strip hotel suffix (e.g. fb-3 -> fb)
                $baseSlug = preg_replace('/-\d+$/', '', $slug);

                switch ($baseSlug) {
                    case 'front-office':
                        return $this->frontOfficeDashboard();
                    case 'housekeeping':
                        if (auth()->user()->hasRole('Laundry Manager')) {
                            return $this->laundryDashboard();
                        }
                        return $this->housekeepingDashboard();
                    case 'laundry':
                        return $this->laundryDashboard();
                    case 'fb':
                        return $this->fbDashboard();
                    case 'finance-revenue':
                        return $this->revenueDashboard($kpiService);
                    case 'engineering':
                        return $this->engineeringDashboard();
                    case 'security':
                        return $this->securityDashboard();
                    default:
                        if ($user->hasRole('Department Manager')) {
                            return $this->departmentDashboard($department);
                        }
                }
            }
        }

        // 2. Default Executive/Admin Dashboard
        return $this->executiveDashboard($kpiService);
    }

    private function departmentDashboard($department) {
        $user = auth()->user();
        
        $teamCount = User::where('department_id', $department->id)->count();
        $tasksCount = DB::table('department_tasks')->where('department_id', $department->id)->count();
        $pendingLeaves = DB::table('leave_requests')->whereIn('employee_profile_id', function($q) use ($department) {
            $q->select('id')->from('employee_profiles')->where('department_id', $department->id);
        })->where('status', 'pending')->count();
        
        return view('admin.dashboards.department', compact('department', 'teamCount', 'tasksCount', 'pendingLeaves'));
    }

    private function hrManagerDashboard()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $now     = Carbon::now();

        // ── Workforce Stats ──────────────────────────────────────────────
        $totalEmployees  = \App\Models\EmployeeProfile::where('hotel_id', $hotelId)->where('is_active', true)->count();
        $presentToday    = \App\Models\AttendanceLog::where('hotel_id', $hotelId)
                                ->where('attendance_date', $now->toDateString())
                                ->whereIn('status', ['present', 'late'])->count();
        $absentToday     = \App\Models\AttendanceLog::where('hotel_id', $hotelId)
                                ->where('attendance_date', $now->toDateString())
                                ->where('status', 'absent')->count();
        $pendingLeaves   = DB::table('leave_requests')
                                ->whereIn('employee_profile_id', function ($q) use ($hotelId) {
                                    $q->select('id')->from('employee_profiles')->where('hotel_id', $hotelId);
                                })->where('status', 'pending')->count();

        // ── Payroll ──────────────────────────────────────────────────────
        $payrollMonth = \App\Models\PayrollRecord::where('hotel_id', $hotelId)
                            ->where('period_month', $now->month)
                            ->where('period_year', $now->year)
                            ->sum('net_salary');

        // ── Performance ──────────────────────────────────────────────────
        $avgPerformance = round(\App\Models\PerformanceReview::whereHas('employee', fn($q) => $q->where('hotel_id', $hotelId))
                            ->avg('overall_score') ?? 0, 1);

        // ── Attendance Chart (last 7 days) ────────────────────────────────
        $attendanceChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $attendanceChart[] = [
                'date'  => $date->format('M d'),
                'count' => \App\Models\AttendanceLog::where('hotel_id', $hotelId)
                                ->where('attendance_date', $date->toDateString())
                                ->whereIn('status', ['present', 'late'])->count(),
            ];
        }

        // ── Department Headcount ──────────────────────────────────────────
        $deptHeadcounts = DB::table('employee_profiles as ep')
            ->join('departments as d', 'd.id', '=', 'ep.department_id')
            ->where('ep.hotel_id', $hotelId)
            ->where('ep.is_active', true)
            ->select('d.name as dept_name', DB::raw('count(*) as headcount'))
            ->groupBy('d.name')
            ->orderByDesc('headcount')
            ->limit(6)
            ->get();

        // ── Recent Hires ──────────────────────────────────────────────────
        $recentHires = \App\Models\EmployeeProfile::with(['user', 'department'])
                            ->where('hotel_id', $hotelId)
                            ->where('is_active', true)
                            ->orderBy('hire_date', 'desc')
                            ->take(5)->get();

        // ── Expiring Contracts (next 30 days) ─────────────────────────────
        $expiringContracts = \App\Models\EmployeeProfile::with(['user', 'department'])
                                ->where('hotel_id', $hotelId)
                                ->where('is_active', true)
                                ->whereNotNull('contract_end_date')
                                ->whereBetween('contract_end_date', [now(), now()->addDays(30)])
                                ->get();

        return view('admin.dashboards.hr-manager', compact(
            'totalEmployees', 'presentToday', 'absentToday', 'pendingLeaves',
            'payrollMonth', 'avgPerformance', 'attendanceChart',
            'deptHeadcounts', 'recentHires', 'expiringContracts'
        ));
    }

    private function frontOfficeDashboard() {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branchId = auth()->user()->branch_id;
        $today = now()->format('Y-m-d');

        $arrivalQuery = Booking::where('hotel_id', $hotelId)
            ->whereDate('check_in', $today)
            ->whereIn('status', ['pending', 'confirmed']);

        $departureQuery = Booking::where('hotel_id', $hotelId)
            ->whereDate('check_out', $today)
            ->where('status', 'checked_in');

        $inHouseQuery = Booking::where('hotel_id', $hotelId)
            ->where('status', 'checked_in');

        $roomQuery = Room::where('hotel_id', $hotelId)
            ->where('operational_status', 'available');

        // Apply Branch Filtering if not SuperAdmin/HotelAdmin
        if ($branchId) {
            $arrivalQuery->where('branch_id', $branchId);
            $departureQuery->where('branch_id', $branchId);
            $inHouseQuery->where('branch_id', $branchId);
            $roomQuery->where('branch_id', $branchId);
        }

        $expectedArrivals = $arrivalQuery->count();
        $expectedDepartures = $departureQuery->count();
        $inHouseGuests = $inHouseQuery->count();
        $availableRooms = $roomQuery->count();

        $todaysArrivals = Booking::with(['user', 'variant.room'])
            ->where('hotel_id', $hotelId)
            ->whereDate('check_in', $today) // Show actually arriving today
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('check_in')
            ->limit(10)
            ->get();

        $vipGuests = Booking::with('user')
            ->where('hotel_id', $hotelId)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereHas('user', function($q) {
                $q->whereIn('loyalty_tier', ['gold', 'platinum']);
            })->limit(5)->get();

        $tasks = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->where('department_id', auth()->user()->department_id)
            ->where('status', '!=', 'completed')
            ->get();

        return view('admin.dashboards.front-office', compact(
            'expectedArrivals', 'expectedDepartures', 'inHouseGuests', 'availableRooms', 'todaysArrivals', 'vipGuests', 'tasks'
        ));
    }

    private function housekeepingDashboard() {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $dirtyRoomsCount = Room::where('hotel_id', $hotelId)->where('cleaning_status', 'dirty')->count();
        $cleanRoomsCount = Room::where('hotel_id', $hotelId)->where('cleaning_status', 'clean')->count();
        $outOfOrderCount = Room::where('hotel_id', $hotelId)->where('cleaning_status', 'out_of_order')->count();
        $maintenanceCount = Room::where('hotel_id', $hotelId)->where('cleaning_status', 'maintenance')->count();

        // Use ServiceRequest (Operations Phase 3) instead of legacy department_tasks
        $cleaningTasks = \App\Models\ServiceRequest::with(['assignee', 'room'])
            ->where('hotel_id', $hotelId)
            ->where('type', 'cleaning')
            ->where('status', '!=', 'completed')
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'normal', 'low')")
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch real Laundry Batch data for the dashboard
        $activeLaundryBatches = \App\Models\ServiceRequest::ofType('laundry_batch')
            ->forHotel($hotelId)
            ->whereIn('status', ['dispatched', 'processing'])
            ->latest()
            ->get();

        // Fetch low inventory for Housekeeping/Laundry categories
        $lowInventory = \App\Models\InventoryItem::where('hotel_id', $hotelId)
            ->whereColumn('current_stock', '<=', 'min_stock_level')
            ->whereIn('category', ['Linen', 'Housekeeping', 'Supplies', 'Laundry'])
            ->limit(3)
            ->get();

        // Fetch recent Lost & Found items
        $lostFoundItems = \App\Models\ServiceRequest::where('hotel_id', $hotelId)
            ->where('type', 'lost_found')
            ->latest()
            ->limit(3)
            ->get();

        $allRooms = \App\Models\Room::where('hotel_id', $hotelId)->orderBy('name')->get();

        return view('admin.dashboards.housekeeping', compact(
            'dirtyRoomsCount', 'cleanRoomsCount', 'outOfOrderCount', 'maintenanceCount', 
            'cleaningTasks', 'activeLaundryBatches', 'lowInventory', 'lostFoundItems', 'allRooms'
        ));
    }

    private function laundryDashboard() {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $stats = [
            'pending'    => \App\Models\ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'open')->count(),
            'processing' => \App\Models\ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'in_progress')->count(),
            'delivered'  => \App\Models\ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'resolved')->count(),
            'active_batches' => \App\Models\ServiceRequest::ofType('laundry_batch')->forHotel($hotelId)->whereIn('status', ['dispatched', 'processing'])->count(),
        ];

        $activeBatches = \App\Models\ServiceRequest::ofType('laundry_batch')
            ->forHotel($hotelId)
            ->whereIn('status', ['dispatched', 'processing'])
            ->latest()
            ->limit(5)
            ->get();

        $recentRequests = \App\Models\ServiceRequest::ofType('laundry')
            ->forHotel($hotelId)
            ->with(['room', 'requester'])
            ->latest()
            ->limit(4)
            ->get();

        $lowInventory = \App\Models\InventoryItem::where('hotel_id', $hotelId)
            ->whereColumn('current_stock', '<=', 'min_stock_level')
            ->whereIn('category', ['Linen', 'Laundry', 'Supplies'])
            ->limit(4)
            ->get();

        $linenInventory = \App\Models\InventoryItem::where('hotel_id', $hotelId)
            ->isLinen()
            ->get();

        // Calculate real efficiency for today
        $today = now()->startOfDay();
        $deliveredToday = \App\Models\ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'resolved')->where('updated_at', '>=', $today)->count();
        $totalToday = \App\Models\ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('created_at', '>=', $today)->count();
        $efficiency = $totalToday > 0 ? round(($deliveredToday / $totalToday) * 100) : 0;

        return view('admin.dashboards.laundry', compact('stats', 'activeBatches', 'recentRequests', 'lowInventory', 'efficiency', 'linenInventory'));
    }

    private function fbDashboard() {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $deptId = auth()->user()->department_id;
        $today = now()->format('Y-m-d');

        // ── Operational Stats ──────────────────────────────────────────
        $fbRevenue = \App\Models\RestaurantOrder::where('hotel_id', $hotelId)
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        $roomServiceCount = \App\Models\RestaurantOrder::where('hotel_id', $hotelId)
            ->where('type', 'room_service')
            ->whereDate('created_at', $today)
            ->count();
            
        $restaurantCovers = \App\Models\RestaurantOrder::where('hotel_id', $hotelId)
            ->where('type', 'table')
            ->whereDate('created_at', $today)
            ->count() * 2;

        // ── Team & HR Stats (Crucial for Dept Manager) ─────────────────
        $teamCount = \App\Models\EmployeeProfile::where('department_id', $deptId)->count();
        $presentToday = \App\Models\AttendanceLog::where('hotel_id', $hotelId)
            ->whereIn('employee_profile_id', function($q) use ($deptId) {
                $q->select('id')->from('employee_profiles')->where('department_id', $deptId);
            })
            ->where('attendance_date', $today)
            ->whereIn('status', ['present', 'late'])->count();

        $pendingLeaves = DB::table('leave_requests')
            ->whereIn('employee_profile_id', function($q) use ($deptId) {
                $q->select('id')->from('employee_profiles')->where('department_id', $deptId);
            })->where('status', 'pending')->count();

        // ── Active Orders & Inventory ──────────────────────────────────
        $activeOrders = \App\Models\RestaurantOrder::with('items.menuItem')
            ->where('hotel_id', $hotelId)
            ->whereIn('status', ['pending', 'preparing'])
            ->latest()
            ->limit(4)
            ->get();

        $lowInventory = \App\Models\InventoryItem::where('hotel_id', $hotelId)
            ->whereColumn('current_stock', '<=', 'min_stock_level')
            ->limit(5)
            ->get();

        $eventsToday = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->where('department_id', $deptId)
            ->whereDate('due_at', $today)
            ->get();

        return view('admin.dashboards.f-and-b', compact(
            'fbRevenue', 'roomServiceCount', 'restaurantCovers', 'activeOrders', 
            'lowInventory', 'eventsToday', 'teamCount', 'presentToday', 'pendingLeaves'
        ));
    }

    public function handleQuickAction(\Illuminate\Http\Request $request) {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $action = $request->input('action');

        try {
            switch ($action) {
                case 'emergency_hike':
                    \App\Models\PricingRule::updateOrCreate(
                        ['hotel_id' => $hotelId, 'name' => 'Emergency Hike'],
                        [
                            'type' => 'occupancy', 
                            'adjustment_value' => 20.00, 
                            'adjustment_type' => 'percentage', 
                            'is_active' => true,
                            'start_date' => now(),
                            'end_date' => now()->addDays(7),
                            'min_occupancy_percentage' => 0
                        ]
                    );
                    $msg = __('Emergency 20% increase applied!');
                    break;
                case 'flash_discount':
                    \App\Models\PricingRule::updateOrCreate(
                        ['hotel_id' => $hotelId, 'name' => 'Flash Sale'],
                        [
                            'type' => 'occupancy', 
                            'adjustment_value' => -15.00, 
                            'adjustment_type' => 'percentage', 
                            'is_active' => true,
                            'start_date' => now(),
                            'end_date' => now()->addDays(2),
                            'min_occupancy_percentage' => 0
                        ]
                    );
                    $msg = __('15% flash discount activated!');
                    break;
                case 'close_inventory':
                    \App\Models\Hotel::where('id', $hotelId)->update(['is_active' => false]);
                    $msg = __('Hotel status set to Inactive (Inventory Closed).');
                    break;
                case 'force_sync':
                    // Trigger job or log
                    \Log::info("Hotel {$hotelId} requested forced OTA sync.");
                    $msg = __('OTA synchronization initiated.');
                    break;
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid action'], 400);
            }

            // Clear cache to reflect changes
            \Cache::forget("revenue_dashboard_data_{$hotelId}");

            return response()->json(['success' => true, 'message' => $msg]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function revenueDashboard(\App\Services\Analytics\KpiService $kpiService) {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $hotel = \App\Models\Hotel::find($hotelId);
        $today = now()->format('Y-m-d');
        $startDate = now()->subDays(30)->format('Y-m-d');

        $cacheKey = "revenue_dashboard_data_{$hotelId}";

        $data = \Cache::remember($cacheKey, 600, function() use ($hotel, $kpiService, $today, $startDate) {
            // 1. Core KPIs & Sparklines
            $sparklines = [];
            for ($i = 9; $i >= 0; $i--) {
                $d = now()->subDays($i)->format('Y-m-d');
                $sparklines['revpar'][] = $kpiService->revpar($hotel, $d);
                $sparklines['adr'][] = $kpiService->adr($hotel, $d);
                $sparklines['occupancy'][] = $kpiService->occupancyRate($hotel, $d);
                $sparklines['alos'][] = $kpiService->alos($hotel, now()->subDays($i+30)->format('Y-m-d'), $d);
            }

            $kpis = [
                'revpar' => end($sparklines['revpar']),
                'adr' => end($sparklines['adr']),
                'occupancy' => round(end($sparklines['occupancy'])),
                'alos' => end($sparklines['alos']),
                'pace' => $kpiService->bookingPace($hotel),
            ];

            // TRevPAR Calculation (Monthly)
            $fbRevenue = \App\Models\RestaurantOrder::where('hotel_id', $hotel->id)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount');
            
            $totalRooms = \App\Models\Room::where('hotel_id', $hotel->id)->count();
            $monthlyRevenue = \App\Models\Booking::where('hotel_id', $hotel->id)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount');
                
            $kpis['trevpar'] = $totalRooms > 0 ? ($monthlyRevenue + $fbRevenue) / ($totalRooms * 30) : 0;

            // 2. Trend Data (Last 14 Days)
            $trends = [
                'labels' => [],
                'revenue' => [],
                'occupancy' => []
            ];

            for ($i = 13; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $trends['labels'][] = now()->subDays($i)->format('M d');
                $trends['revenue'][] = round(\App\Models\Booking::where('hotel_id', $hotel->id)
                    ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
                    ->whereDate('check_in', '<=', $date)
                    ->whereDate('check_out', '>', $date)
                    ->get()->sum(function($b) {
                        $nights = \Carbon\Carbon::parse($b->check_in)->diffInDays($b->check_out) ?: 1;
                        return $b->total_amount / $nights;
                    }), 2);
                $trends['occupancy'][] = round($kpiService->occupancyRate($hotel, $date), 1);
            }

            // 3. Source Distribution
            $sourceStats = $kpiService->revenueBySource($hotel, $startDate, $today);

            // 4. Active Pricing Rules
            $pricingRules = \App\Models\PricingRule::where('hotel_id', $hotel->id)
                ->where('is_active', true)
                ->get();

            return [
                'kpis' => $kpis,
                'trends' => $trends,
                'sourceStats' => $sourceStats,
                'pricingRules' => $pricingRules,
                'sparklines' => $sparklines
            ];
        });

        $current_hotel = $hotel;
        return view('admin.dashboards.revenue', array_merge($data, compact('current_hotel')));
    }

    private function engineeringDashboard() {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        // Use ServiceRequest (Operations Phase 3) for tickets
        $openTickets = \App\Models\ServiceRequest::where('hotel_id', $hotelId)
            ->where('type', 'maintenance')
            ->where('status', '!=', 'resolved')
            ->count();

        $resolvedToday = \App\Models\ServiceRequest::where('hotel_id', $hotelId)
            ->where('type', 'maintenance')
            ->whereIn('status', ['resolved', 'closed'])
            ->whereDate('updated_at', today())
            ->count();

        $criticalTasks = \App\Models\ServiceRequest::with(['room', 'assignee'])
            ->where('hotel_id', $hotelId)
            ->where('type', 'maintenance')
            ->where('status', '!=', 'resolved')
            ->whereIn('priority', ['high', 'urgent'])
            ->orderBy('created_at', 'desc')
            ->get();

        $maintenanceRoomsCount = Room::where('hotel_id', $hotelId)->where('cleaning_status', 'maintenance')->count();

        $preventiveMaintenances = \App\Models\PreventiveMaintenance::where('hotel_id', $hotelId)
            ->orderBy('scheduled_date')
            ->limit(5)
            ->get();

        $systemHealthLogs = \App\Models\SystemHealthLog::where('hotel_id', $hotelId)->get();

        return view('admin.dashboards.engineering', compact(
            'openTickets', 'resolvedToday', 'criticalTasks', 'maintenanceRoomsCount', 'preventiveMaintenances', 'systemHealthLogs'
        ));
    }

    private function securityDashboard() {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $today = now()->format('Y-m-d');

        // Security Department Tasks
        $securityDeptIds = DB::table('departments')
            ->where('hotel_id', $hotelId)
            ->where('slug', 'like', 'security%')
            ->pluck('id');

        $activeIncidents = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->whereIn('department_id', $securityDeptIds)
            ->where('status', '!=', 'completed')
            ->where('priority', 'emergency')
            ->count();

        $patrolsTotal = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->whereIn('department_id', $securityDeptIds)
            ->whereDate('due_at', $today)
            ->count();
            
        $patrolsCompleted = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->whereIn('department_id', $securityDeptIds)
            ->where('status', 'completed')
            ->whereDate('due_at', $today)
            ->count();

        // Incident Logs (Emergency or High priority tasks)
        $incidentLogs = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->whereIn('department_id', $securityDeptIds)
            ->whereIn('priority', ['emergency', 'high'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Scheduled Patrols (Medium/Low priority tasks)
        $scheduledPatrols = DB::table('department_tasks')
            ->where('hotel_id', $hotelId)
            ->whereIn('department_id', $securityDeptIds)
            ->whereIn('priority', ['medium', 'low'])
            ->whereDate('due_at', $today)
            ->orderBy('due_at')
            ->get();

        return view('admin.dashboards.security', compact(
            'activeIncidents', 'patrolsTotal', 'patrolsCompleted', 'incidentLogs', 'scheduledPatrols'
        ));
    }

    private function executiveDashboard(\App\Services\Analytics\KpiService $kpiService)
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $hotel = \App\Models\Hotel::find($hotelId);
        $today = now()->format('Y-m-d');
        
        $query = Booking::query();
        $roomQuery = Room::query();
        $userQuery = User::query();

        if ($hotelId) {
            $query->where('hotel_id', $hotelId);
            $roomQuery->where('hotel_id', $hotelId);
            $userQuery->where('hotel_id', $hotelId);
        }

        $stats = [
            'rooms_count'     => $roomQuery->where('status', 1)->count(),
            'bookings_count'  => $query->count(),
            'customers_count' => $userQuery->role('Customer')->count(),
        ];

        // ── Revenue ───────────────────────────────────────────
        $revenueToday = (clone $query)->where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('base_amount');

        $revenueMonth = (clone $query)->where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('base_amount');

        $revenueTotal = (clone $query)->where('payment_status', 'paid')->sum('base_amount');

        // ── Advanced Hospitality Metrics (ADR, RevPAR, Occupancy) ──
        $occupancyRate = round($kpiService->occupancyRate($hotel, $today));
        $adr = $kpiService->adr($hotel, $today);
        $revpar = $kpiService->revpar($hotel, $today);

        $stats['adr']    = number_format($adr, 2);
        $stats['revpar'] = number_format($revpar, 2);

        // ── Bookings Over Last 30 Days (Line Chart) ───────────
        $chartQuery = Booking::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            );
        
        if ($hotelId) {
            $chartQuery->where('hotel_id', $hotelId);
        }

        $bookingsByDay = $chartQuery->where('created_at', '>=', now()->subDays(29))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartDays   = [];
        $chartCounts = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartDays[]   = now()->subDays($i)->format('M d');
            $chartCounts[] = $bookingsByDay->has($date) ? (int)$bookingsByDay[$date]->count : 0;
        }

        // ── Revenue Over Last 30 Days (Area Chart) ────────────
        $revenueByDay = Booking::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(base_amount) as total')
            )
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(29))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartRevenue = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartRevenue[] = $revenueByDay->has($date) ? (float)$revenueByDay[$date]->total : 0;
        }

        // ── Booking Status Breakdown (Donut Chart) ────────────
        $statusQuery = Booking::query();
        if ($hotelId) { $statusQuery->where('hotel_id', $hotelId); }
        $statusBreakdown = $statusQuery->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $recentQuery = Booking::with(['user', 'variant.room']);
        if ($hotelId) { $recentQuery->where('hotel_id', $hotelId); }
        $recentBookings = $recentQuery->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'revenueToday',
            'revenueMonth',
            'revenueTotal',
            'occupancyRate',
            'chartDays',
            'chartCounts',
            'chartRevenue',
            'statusBreakdown',
            'recentBookings'
        ));
    }
}
