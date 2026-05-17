<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\PayrollRecord;
use App\Models\EmployeeProfile;
use App\Models\PerformanceReview;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HRReportController extends Controller
{
    public function dashboard()
    {
        $now = now();
        // NOTE: All Model queries below are automatically scoped to the current hotel
        // via HotelScope global scope defined in each Model's booted() method.
        // DO NOT remove this comment — it documents the security boundary.

        $stats = [
            // HotelScope filters by auth()->user()->hotel_id automatically
            'total_employees'    => EmployeeProfile::where('is_active', true)->count(),
            'present_today'      => AttendanceLog::where('attendance_date', $now->toDateString())
                                        ->whereIn('status', ['present', 'late'])
                                        ->count(),
            'absent_today'       => AttendanceLog::where('attendance_date', $now->toDateString())
                                        ->where('status', 'absent')
                                        ->count(),
            'avg_performance'    => PerformanceReview::avg('overall_score') ?? 0,
            'total_payroll_month'=> PayrollRecord::where('period_month', $now->month)
                                        ->where('period_year', $now->year)
                                        ->sum('net_salary'),
        ];

        // Chart Data: Attendance over last 7 days (scoped via HotelScope)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $chartData[] = [
                'date'  => $date->format('M d'),
                'count' => AttendanceLog::where('attendance_date', $date->toDateString())
                               ->whereIn('status', ['present', 'late'])
                               ->count(),
            ];
        }

        // Recently Hired (Last 5)
        $recentHires = EmployeeProfile::with(['user', 'department'])
            ->where('is_active', true)
            ->orderBy('hire_date', 'desc')
            ->take(5)
            ->get();

        // Expiring Contracts (Next 30 days)
        $expiringContracts = EmployeeProfile::with(['user', 'department'])
            ->where('is_active', true)
            ->whereNotNull('contract_end_date')
            ->whereBetween('contract_end_date', [now(), now()->addDays(30)])
            ->get();

        return view('admin.hr.reports.dashboard', compact('stats', 'chartData', 'recentHires', 'expiringContracts'));
    }

    public function attendanceReport(Request $request)
    {
        $fromDate = $request->get('from', now()->startOfMonth()->toDateString());
        $toDate   = $request->get('to', now()->toDateString());
        $employeeId = $request->get('employee_id');

        $employees = EmployeeProfile::with('user')->where('is_active', true)->get();

        // HotelScope applied automatically — no raw hotel_id filter needed
        $query = AttendanceLog::with(['employee.user', 'employee.department'])
            ->whereBetween('attendance_date', [$fromDate, $toDate]);

        if ($employeeId) {
            $query->where('employee_profile_id', $employeeId);
        }

        $logs = $query->orderBy('attendance_date', 'desc')->get();

        return view('admin.hr.reports.attendance', compact('logs', 'fromDate', 'toDate', 'employees', 'employeeId'));
    }
}
