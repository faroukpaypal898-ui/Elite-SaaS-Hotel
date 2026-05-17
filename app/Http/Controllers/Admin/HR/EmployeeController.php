<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\EmployeeProfile;
use App\Models\Department;
use App\Models\Branch;
use App\Models\User;
use App\Models\JobTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $branches    = Branch::where('hotel_id', auth()->user()->hotel_id)->get();
        $departments = Department::all(); // HotelScope applied
        
        $query = EmployeeProfile::query()->with(['user', 'branch', 'department']);

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $employees = $query->paginate(15);

        return view('admin.hr.employees.index', compact('employees', 'branches', 'departments'));
    }

    public function create()
    {
        $branches    = Branch::where('hotel_id', auth()->user()->hotel_id)->get();
        $departments = Department::all(); // HotelScope applied
        $jobTitles   = JobTitle::all();
        return view('admin.hr.employees.create', compact('branches', 'departments', 'jobTitles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'job_title_id' => 'required|exists:job_titles,id',
            'national_id' => 'required|string',
            'employment_type' => 'required|in:full_time,part_time,contract,seasonal',
            'hire_date' => 'required|date',
            'base_salary' => 'required|numeric|min:0',
            'salary_currency' => 'required|string|max:3',
            'salary_cycle' => 'required|in:monthly,biweekly,weekly',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'bank_account_details' => 'required|array',
            'bio' => 'nullable|string',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'hotel_id' => auth()->user()->hotel_id ?? app('tenant')->id,
                'department_id' => $validated['department_id'],
                'job_title_id' => $validated['job_title_id'],
            ]);

            $user->assignRole('Employee');

            $photoPath = null;
            if ($request->hasFile('profile_photo')) {
                $photoPath = $request->file('profile_photo')->store('hr/photos', 'public');
            }

            EmployeeProfile::create([
                'user_id' => $user->id,
                'hotel_id' => auth()->user()->hotel_id ?? app('tenant')->id,
                'branch_id' => $validated['branch_id'],
                'department_id' => $validated['department_id'],
                'job_title' => $validated['job_title'],
                'national_id' => $validated['national_id'],
                'employment_type' => $validated['employment_type'],
                'hire_date' => $validated['hire_date'],
                'base_salary' => $validated['base_salary'],
                'salary_currency' => $validated['salary_currency'],
                'salary_cycle' => $validated['salary_cycle'],
                'bank_account_details' => $validated['bank_account_details'],
                'emergency_contact_name' => $validated['emergency_contact_name'],
                'emergency_contact_phone' => $validated['emergency_contact_phone'],
                'profile_photo' => $photoPath,
                'bio' => $validated['bio'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('admin.hr.employees.index')
                ->with('success', 'Employee hired successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating employee: ' . $e->getMessage());
        }
    }

    public function show(EmployeeProfile $employee)
    {
        return view('admin.hr.employees.show', compact('employee'));
    }

    public function edit(EmployeeProfile $employee)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jobTitles = JobTitle::all();
        return view('admin.hr.employees.edit', compact('employee', 'branches', 'departments', 'jobTitles'));
    }

    public function update(Request $request, EmployeeProfile $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'job_title_id' => 'required|exists:job_titles,id',
            'national_id' => 'required|string|max:255',
            'employment_type' => 'required|string',
            'hire_date' => 'required|date',
            'base_salary' => 'required|numeric',
            'salary_currency' => 'required|string|size:3',
            'salary_cycle' => 'required|string',
            'bank_account_details' => 'required|array',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
        ]);

        $employee->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'job_title_id' => $validated['job_title_id'],
            'department_id' => $validated['department_id'],
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($employee->profile_photo && Storage::disk('public')->exists($employee->profile_photo)) {
                Storage::disk('public')->delete($employee->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('hr/photos', 'public');
        } else {
            // Ensure we don't overwrite with null if no new photo is uploaded
            unset($validated['profile_photo']);
        }

        $employee->update($validated);

        return redirect()->route('admin.hr.employees.index')
            ->with('success', 'Employee profile updated successfully.');
    }

    public function destroy(EmployeeProfile $employee)
    {
        $user = $employee->user;
        $employee->delete();
        $user->delete();

        return redirect()->route('admin.hr.employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function export(Request $request)
    {
        $query = EmployeeProfile::query()->with(['user', 'branch', 'department']);

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $employees = $query->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=employees_export_" . date('Y-m-d') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Name', 'Email', 'Job Title', 'Branch', 'Department', 'Hire Date', 'Base Salary', 'Currency'];

        $callback = function() use($employees, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($employees as $emp) {
                fputcsv($file, [
                    $emp->user->name,
                    $emp->user->email,
                    $emp->job_title,
                    $emp->branch->name,
                    $emp->department->name,
                    $emp->hire_date->format('Y-m-d'),
                    $emp->base_salary,
                    $emp->salary_currency,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
