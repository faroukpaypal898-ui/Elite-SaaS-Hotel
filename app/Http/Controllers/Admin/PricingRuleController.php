<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingRule;
use App\Jobs\PricingProjectorJob;
use Illuminate\Http\Request;

class PricingRuleController extends Controller
{
    public function index(Request $request)
    {
        $rules = PricingRule::search($request->search)
            ->orderBy('priority', 'desc')
            ->paginate(10);
        return view('admin.pricing_rules.index', compact('rules'));
    }

    public function dashboard()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $projectedPrices = \App\Models\ProjectedPrice::with('roomVariant.room')
            ->where('hotel_id', $hotelId)
            ->where('date', '>=', now()->format('Y-m-d'))
            ->where('date', '<=', now()->addDays(14)->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->get()
            ->groupBy('date');

        return view('admin.pricing_rules.dashboard', compact('projectedPrices'));
    }

    public function runProjector()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        PricingProjectorJob::dispatch($hotelId);
        return redirect()->route('admin.pricing-rules.dashboard')
            ->with('success', 'Pricing projector dispatched! Data will refresh shortly.');
    }

    public function create()
    {
        return view('admin.pricing_rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:season,weekend,occupancy,special_event',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'min_occupancy_percentage' => 'nullable|integer|min:0|max:100',
            'max_occupancy_percentage' => 'nullable|integer|min:0|max:100',
            'priority' => 'required|integer|min:0',
        ]);

        $validated['hotel_id'] = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $rule = PricingRule::create($validated);

        \App\Models\ActivityLog::log('pricing_rule_created', "Created pricing rule: {$rule->name}", $rule);
        \App\Events\PricingRuleUpdated::dispatch($rule);

        return redirect()->route('admin.pricing-rules.index')->with('success', 'Pricing Rule added successfully.');
    }

    public function edit(PricingRule $pricingRule)
    {
        return view('admin.pricing_rules.edit', compact('pricingRule'));
    }

    public function update(Request $request, PricingRule $pricingRule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:season,weekend,occupancy,special_event',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'min_occupancy_percentage' => 'nullable|integer|min:0|max:100',
            'max_occupancy_percentage' => 'nullable|integer|min:0|max:100',
            'priority' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if (!$request->has('is_active')) {
            $validated['is_active'] = 0;
        }

        $oldData = $pricingRule->only(array_keys($validated));
        $pricingRule->update($validated);

        \App\Models\ActivityLog::log('pricing_rule_updated', "Updated pricing rule: {$pricingRule->name}", $pricingRule, ['old' => $oldData, 'new' => $validated]);
        \App\Events\PricingRuleUpdated::dispatch($pricingRule);

        return redirect()->route('admin.pricing-rules.index')->with('success', 'Pricing Rule updated successfully.');
    }

    public function destroy(PricingRule $pricingRule)
    {
        $pricingRule->delete();
        return redirect()->route('admin.pricing-rules.index')->with('success', 'Pricing Rule deleted successfully.');
    }
}
