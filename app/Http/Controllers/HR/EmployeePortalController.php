<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\PayrollRecord;
use App\Models\LeaveRequest;
use App\Models\EmployeeProfile;
use Illuminate\Http\Request;

class EmployeePortalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $employee = $user->employeeProfile;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Employee profile not found.');
        }

        $recentAttendance = AttendanceLog::where('employee_profile_id', $employee->id)
            ->latest('attendance_date')
            ->limit(5)
            ->get();

        $recentPayroll = PayrollRecord::where('employee_profile_id', $employee->id)
            ->where('status', 'approved')
            ->latest('period_year')
            ->latest('period_month')
            ->limit(3)
            ->get();

        $pendingLeaves = LeaveRequest::where('employee_profile_id', $employee->id)
            ->where('status', 'pending')
            ->get();

        return view('hr.portal.index', compact('employee', 'recentAttendance', 'recentPayroll', 'pendingLeaves'));
    }

    public function attendance()
    {
        $employee = auth()->user()->employeeProfile;
        $logs = AttendanceLog::where('employee_profile_id', $employee->id)
            ->latest('attendance_date')
            ->paginate(20);

        return view('hr.portal.attendance', compact('logs'));
    }

    public function payroll()
    {
        $employee = auth()->user()->employeeProfile;
        $records = PayrollRecord::where('employee_profile_id', $employee->id)
            ->where('status', 'approved')
            ->latest('period_year')
            ->latest('period_month')
            ->get();

        return view('hr.portal.payroll', compact('records'));
    }
}
