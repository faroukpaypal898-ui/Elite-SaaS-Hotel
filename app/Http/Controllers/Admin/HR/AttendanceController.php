<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\EmployeeProfile;
use App\Models\Branch;
use App\Models\Department;
use App\Services\HR\AttendanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $branchId = $request->input('branch_id');
        $departmentId = $request->input('department_id');

        $branches    = Branch::where('hotel_id', auth()->user()->hotel_id)->get();
        $departments = Department::all(); // Scoped via HotelScope automatically

        $query = AttendanceLog::with(['employee.user', 'employee.department'])
            ->where('attendance_date', $date);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        if ($departmentId) {
            $query->whereHas('employee', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        $logs = $query->paginate(20);

        // Stats
        $stats = [
            'total' => $logs->total(),
            'late' => (clone $query)->where('status', 'late')->count(),
            'present' => (clone $query)->where('status', 'present')->count(),
        ];

        return view('admin.hr.attendance.index', compact('logs', 'branches', 'departments', 'date', 'stats'));
    }

    public function create()
    {
        $branches    = Branch::where('hotel_id', auth()->user()->hotel_id)->get();
        $departments = Department::all(); // Scoped via HotelScope
        $employees   = EmployeeProfile::with('user')->where('is_active', true)->get(); // Scoped via HotelScope
        return view('admin.hr.attendance.create', compact('branches', 'departments', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_profile_id' => 'required|exists:employee_profiles,id',
            'type' => 'required|in:in,out',
            'notes' => 'nullable|string',
        ]);

        $employee = EmployeeProfile::findOrFail($validated['employee_profile_id']);

        try {
            if ($validated['type'] === 'in') {
                $this->attendanceService->checkIn($employee, 'manual', $validated['notes']);
                $msg = "Employee checked in successfully.";
            } else {
                $this->attendanceService->checkOut($employee, 'manual', $validated['notes']);
                $msg = "Employee checked out successfully.";
            }

            return redirect()->route('admin.hr.attendance.index')
                ->with('success', $msg);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(AttendanceLog $attendance)
    {
        return view('admin.hr.attendance.show', compact('attendance'));
    }

    public function kiosk()
    {
        return view('admin.hr.attendance.kiosk');
    }

    public function processKiosk(Request $request)
    {
        $validated = $request->validate([
            'pin_code' => 'required|string',
            'type' => 'required|in:in,out',
        ]);

        $employee = EmployeeProfile::where('pin_code', $validated['pin_code'])
            ->where('hotel_id', auth()->user()->hotel_id)
            ->first();

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Invalid PIN code.']);
        }

        try {
            if ($validated['type'] === 'in') {
                $this->attendanceService->checkIn($employee, 'kiosk');
                $msg = "Welcome, {$employee->user->name}! Checked in successfully.";
            } else {
                $this->attendanceService->checkOut($employee, 'kiosk');
                $msg = "Goodbye, {$employee->user->name}! Checked out successfully.";
            }

            return response()->json(['success' => true, 'message' => $msg]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
