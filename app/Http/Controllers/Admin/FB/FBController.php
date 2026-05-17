<?php

namespace App\Http\Controllers\Admin\FB;

use App\Http\Controllers\Controller;
use App\Models\EmployeeProfile;
use App\Models\AttendanceLog;
use App\Models\LeaveRequest;
use App\Models\InventoryItem;
use App\Models\RestaurantOrder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FBController extends Controller
{
    /**
     * View F&B Team Attendance and Pending Leaves
     */
    public function team()
    {
        $deptId = auth()->user()->department_id;
        $today = now()->format('Y-m-d');

        $staff = EmployeeProfile::with(['user', 'jobTitle'])
            ->where('department_id', $deptId)
            ->get();

        $attendanceToday = AttendanceLog::whereIn('employee_profile_id', $staff->pluck('id'))
            ->where('attendance_date', $today)
            ->get()
            ->keyBy('employee_profile_id');

        $pendingLeaves = LeaveRequest::with('employee.user')
            ->whereIn('employee_profile_id', $staff->pluck('id'))
            ->where('status', 'pending')
            ->get();

        return view('admin.fb.team', compact('staff', 'attendanceToday', 'pendingLeaves'));
    }

    /**
     * View F&B Specific Inventory (Food, Beverage, Kitchen Supplies)
     */
    public function inventory()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $inventory = InventoryItem::where('hotel_id', $hotelId)
            ->whereIn('category', ['Food', 'Beverage', 'Kitchen', 'Bar', 'Supplies'])
            ->orderBy('current_stock', 'asc')
            ->get();

        return view('admin.fb.inventory', compact('inventory'));
    }

    /**
     * F&B Analytics & Revenue Reports
     */
    public function analytics()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $monthStart = now()->startOfMonth();
        $today = now()->toDateString();

        $dailyRevenue = RestaurantOrder::where('hotel_id', $hotelId)
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        $monthlyRevenue = RestaurantOrder::where('hotel_id', $hotelId)
            ->where('created_at', '>=', $monthStart)
            ->sum('total_amount');

        $topItems = DB::table('restaurant_order_items')
            ->join('menu_items', 'menu_items.id', '=', 'restaurant_order_items.menu_item_id')
            ->join('restaurant_orders', 'restaurant_orders.id', '=', 'restaurant_order_items.restaurant_order_id')
            ->where('restaurant_orders.hotel_id', $hotelId)
            ->select('menu_items.name', DB::raw('SUM(restaurant_order_items.quantity) as total_qty'))
            ->groupBy('menu_items.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('admin.fb.analytics', compact('dailyRevenue', 'monthlyRevenue', 'topItems'));
    }
}
