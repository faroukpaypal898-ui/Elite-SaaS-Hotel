<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = SubscriptionPlan::search($request->search)
            ->oldest('price_monthly')
            ->paginate(10);
        return view('admin.superadmin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.superadmin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100|unique:subscription_plans,name',
            'description'   => 'nullable|string',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly'  => 'required|numeric|min:0',
            'max_rooms'     => 'required|integer|min:1',
            'max_branches'  => 'required|integer|min:1',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $plan = SubscriptionPlan::create($validated);

        ActivityLog::log('plan.created', $plan, ['name' => $plan->name]);

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan "' . $plan->name . '" created successfully.');
    }

    public function edit(SubscriptionPlan $plan)
    {
        return view('admin.superadmin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100|unique:subscription_plans,name,' . $plan->id,
            'description'   => 'nullable|string',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly'  => 'required|numeric|min:0',
            'max_rooms'     => 'required|integer|min:1',
            'max_branches'  => 'required|integer|min:1',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', false);

        $plan->update($validated);

        ActivityLog::log('plan.updated', $plan, ['name' => $plan->name]);

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $name = $plan->name;
        $plan->update(['is_active' => false]);

        ActivityLog::log('plan.deactivated', $plan, ['name' => $name]);

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan "' . $name . '" has been deactivated.');
    }
}
