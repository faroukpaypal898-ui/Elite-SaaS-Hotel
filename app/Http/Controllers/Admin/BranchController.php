<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::search($request->search)
            ->latest()
            ->paginate(10);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $hotel = app('tenant');
        if ($hotel && !$hotel->canAddBranch()) {
            return redirect()->route('admin.branches.index')->with('error', 'You have reached the maximum number of branches allowed for your plan (' . $hotel->maxBranches() . '). Please upgrade your plan.');
        }

        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $hotel = app('tenant');
        
        if (!$hotel) {
            return redirect()->back()->with('error', 'Unable to determine hotel context.');
        }

        if (!$hotel->canAddBranch()) {
            return redirect()->route('admin.branches.index')->with('error', 'You have reached the maximum number of branches allowed for your plan. Please upgrade your plan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['hotel_id'] = $hotel->id;
        $validated['is_active'] = $request->boolean('is_active', true);

        Branch::create($validated);

        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully.');
    }

    public function edit(Branch $branch)
    {
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', $branch->is_active);

        $branch->update($validated);

        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('admin.branches.index')->with('success', 'Branch deleted successfully.');
    }
}
