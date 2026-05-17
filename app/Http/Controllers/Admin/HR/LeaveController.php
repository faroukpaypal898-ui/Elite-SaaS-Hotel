<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\EmployeeProfile;
use App\Services\HR\LeaveService;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    protected $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index(Request $request)
    {
        $query = LeaveRequest::with(['employee.user', 'employee.department']);

        // Filtering
        if ($request->filled('employee_id')) {
            $query->where('employee_profile_id', $request->employee_id);
        }

        if ($request->filled('from')) {
            $query->where('from_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->where('to_date', '<=', $request->to);
        }

        $requests = $query->latest()->paginate(15);
        $employees = EmployeeProfile::with('user')->get();

        return view('admin.hr.leaves.index', compact('requests', 'employees'));
    }

    public function create()
    {
        $employees = EmployeeProfile::with('user')->get();
        return view('admin.hr.leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_profile_id' => 'required|exists:employee_profiles,id',
            'type' => 'required|string',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'nullable|string',
        ]);

        try {
            $employee = EmployeeProfile::findOrFail($validated['employee_profile_id']);
            $this->leaveService->submitRequest($employee, $validated);
            
            return redirect()->route('admin.hr.leaves.index')
                ->with('success', __('hr.leave_submitted_success'));
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(LeaveRequest $leave)
    {
        $this->authorize('view', $leave);
        $leave->load(['employee.user', 'employee.department', 'deptManager', 'hrManager', 'admin', 'rejector']);
        return view('admin.hr.leaves.show', compact('leave'));
    }

    public function approve(Request $request, LeaveRequest $leave)
    {
        $level = $request->input('level');
        $this->authorize('approve', [$leave, $level]);
        
        $notes = $request->input('notes');
        $this->leaveService->approve($leave, $level, auth()->id(), $notes);
        return back()->with('success', __('hr.leave_approved_success', ['level' => $level]));
    }

    public function reject(Request $request, LeaveRequest $leave)
    {
        $this->authorize('reject', $leave);
        $request->validate(['reason' => 'required|string']);
        $this->leaveService->reject($leave, auth()->id(), $request->reason);
        return back()->with('success', __('hr.leave_rejected_success'));
    }
}
