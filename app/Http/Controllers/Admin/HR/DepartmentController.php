<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::all();
        $query = Department::query()->with('branch');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $departments = $query->paginate(10);

        return view('admin.hr.departments.index', compact('departments', 'branches'));
    }

    public function create()
    {
        $branches = Branch::all();
        return view('admin.hr.departments.create', compact('branches'));
    }

    public function show(Department $department)
    {
        return redirect()->route('admin.hr.departments.edit', $department);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['hotel_id'] = auth()->user()->hotel_id ?? app('tenant')->id;
        $validated['slug'] = Str::slug($validated['name']);

        Department::create($validated);

        return redirect()->route('admin.hr.departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        $branches = Branch::all();
        return view('admin.hr.departments.edit', compact('department', 'branches'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $department->update($validated);

        return redirect()->route('admin.hr.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('admin.hr.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
