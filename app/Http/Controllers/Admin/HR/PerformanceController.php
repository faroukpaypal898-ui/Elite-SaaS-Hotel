<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\PerformanceReview;
use App\Models\EmployeeProfile;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function index()
    {
        $reviews = PerformanceReview::with(['employee.user', 'employee.department'])
            ->latest()
            ->paginate(15);

        return view('admin.hr.performance.index', compact('reviews'));
    }

    public function create()
    {
        $employees = EmployeeProfile::with('user')->get();
        return view('admin.hr.performance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_profile_id' => 'required|exists:employee_profiles,id',
            'period_label' => 'required|string',
            'review_date' => 'required|date',
            'punctuality_score' => 'required|integer|min:1|max:10',
            'productivity_score' => 'required|integer|min:1|max:10',
            'teamwork_score' => 'required|integer|min:1|max:10',
            'attitude_score' => 'required|integer|min:1|max:10',
            'strengths' => 'nullable|string',
            'improvements' => 'nullable|string',
            'goals_next_period' => 'nullable|string',
        ]);

        $overallScore = ($validated['punctuality_score'] + $validated['productivity_score'] + $validated['teamwork_score'] + $validated['attitude_score']) / 4;

        PerformanceReview::create(array_merge($validated, [
            'hotel_id' => session('hotel_id') ?? auth()->user()->hotel_id ?? app('tenant')->id,
            'reviewer_id' => auth()->id(),
            'overall_score' => $overallScore
        ]));

        return redirect()->route('admin.hr.performance.index')
            ->with('success', 'Performance review recorded.');
    }

    public function show(PerformanceReview $performance)
    {
        $performance->load(['employee.user', 'employee.department', 'reviewer']);
        return view('admin.hr.performance.show', ['review' => $performance]);
    }
}
