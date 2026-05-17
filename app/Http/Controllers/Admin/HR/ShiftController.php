<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Branch;
use App\Models\Department;
use App\Models\EmployeeProfile;
use App\Models\EmployeeShift;
use App\Services\HR\ShiftScheduler;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    protected $scheduler;

    public function __construct(ShiftScheduler $scheduler)
    {
        $this->scheduler = $scheduler;
    }

    public function index()
    {
        $shifts = Shift::with(['branch', 'department'])->paginate(10);
        return view('admin.hr.shifts.index', compact('shifts'));
    }

    public function create()
    {
        $branches    = Branch::where('hotel_id', auth()->user()->hotel_id)->get();
        $departments = Department::all(); // HotelScope applied
        return view('admin.hr.shifts.create', compact('branches', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
            'start_time' => 'required',
            'end_time' => 'required',
            'days_of_week' => 'required|array',
            'break_duration_minutes' => 'required|integer|min:0',
            'is_overnight' => 'boolean',
        ]);

        $validated['hotel_id'] = auth()->user()->hotel_id ?? app('tenant')->id;
        
        Shift::create($validated);

        return redirect()->route('admin.hr.shifts.index')
            ->with('success', 'Shift created successfully.');
    }

    public function assign()
    {
        $employees = EmployeeProfile::with('user')->where('is_active', true)->get(); // HotelScope applied
        $shifts    = Shift::where('is_active', true)->get(); // HotelScope applied
        return view('admin.hr.shifts.assign', compact('employees', 'shifts'));
    }

    public function processAssign(Request $request)
    {
        $validated = $request->validate([
            'employee_profile_id' => 'required|exists:employee_profiles,id',
            'shift_id' => 'required|exists:shifts,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
            'is_override' => 'boolean',
            'override_reason' => 'nullable|string',
        ]);

        $employee = EmployeeProfile::findOrFail($validated['employee_profile_id']);
        $shift = Shift::findOrFail($validated['shift_id']);

        $this->scheduler->assignShift(
            $employee,
            $shift,
            now()->parse($validated['effective_from']),
            $validated['effective_to'] ? now()->parse($validated['effective_to']) : null,
            $validated['is_override'] ?? false,
            $validated['override_reason']
        );

        return redirect()->route('admin.hr.shifts.index')
            ->with('success', 'Shift assigned successfully.');
    }

    public function employeeHistory($employeeId)
    {
        $history = EmployeeShift::where('employee_profile_id', $employeeId)
            ->with('shift')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($history);
    }

    public function destroyAssignment(EmployeeShift $employeeShift)
    {
        $employeeShift->delete();
        return response()->json(['success' => true]);
    }

    public function roster(Request $request)
    {
        $dateStr = $request->input('date', now()->toDateString());
        $date = \Carbon\Carbon::parse($dateStr);
        $dayOfWeek = $date->dayOfWeekIso;

        $shifts = Shift::where('is_active', true)->get();
        $employees = EmployeeProfile::with(['user', 'department', 'employeeShifts' => function($q) use ($dateStr) {
            $q->where('effective_from', '<=', $dateStr)
              ->where(function($query) use ($dateStr) {
                  $query->whereNull('effective_to')
                        ->orWhere('effective_to', '>=', $dateStr);
              })
              ->orderBy('is_override', 'desc')
              ->orderBy('effective_from', 'desc')
              ->orderBy('id', 'desc')
              ->with('shift');
        }])->where('is_active', true)->get();

        $roster = [];
        foreach ($shifts as $shift) {
            $roster[$shift->id] = [
                'shift' => $shift,
                'employees' => collect()
            ];
        }

        foreach ($employees as $emp) {
            $employeeShift = $emp->employeeShifts->first();
            if ($employeeShift && $employeeShift->shift) {
                $shift = $employeeShift->shift;
                $days = is_string($shift->days_of_week) ? json_decode($shift->days_of_week, true) : $shift->days_of_week;
                
                // Normalize string days to integers for backward compatibility
                $dayMap = ['monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6, 'sunday' => 7];
                $normalizedDays = array_map(function($d) use ($dayMap) {
                    return is_numeric($d) ? (int)$d : ($dayMap[strtolower($d)] ?? $d);
                }, $days ?? []);

                if (in_array($dayOfWeek, $normalizedDays)) {
                    if (isset($roster[$shift->id])) {
                        $roster[$shift->id]['employees']->push($emp);
                    }
                }
            }
        }

        return view('admin.hr.shifts.roster', compact('shifts', 'roster', 'date'));
    }

    public function edit(Shift $shift)
    {
        $branches    = Branch::where('hotel_id', auth()->user()->hotel_id)->get();
        $departments = Department::all();
        return view('admin.hr.shifts.edit', compact('shift', 'branches', 'departments'));
    }

    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
            'start_time' => 'required',
            'end_time' => 'required',
            'days_of_week' => 'required|array',
            'break_duration_minutes' => 'required|integer|min:0',
            'is_overnight' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $shift->update($validated);

        return redirect()->route('admin.hr.shifts.index')
            ->with('success', 'Shift updated successfully.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return redirect()->route('admin.hr.shifts.index')
            ->with('success', 'Shift deleted successfully.');
    }
}
