<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UpsellItem;
use Illuminate\Http\Request;

class UpsellItemController extends Controller
{
    public function index(Request $request)
    {
        // Typically scoped by Hotel context, but keeping all if SuperAdmin or single instance
        $upsells = UpsellItem::search($request->search)
            ->latest()
            ->paginate(10);
        return view('admin.upsells.index', compact('upsells'));
    }

    public function create()
    {
        return view('admin.upsells.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'pricing_type'=> 'required|in:once,per_night,per_person',
            'icon'        => 'nullable|string|max:100',
            'category'    => 'required|in:transport,dining,wellness,experiences',
        ]);

        $validated['hotel_id'] = session('impersonating_hotel', auth()->user()->hotel_id);
        
        if (!$validated['hotel_id']) {
             return redirect()->back()->with('error', 'Cannot determine hotel context. Please try again.');
        }

        UpsellItem::create($validated);

        return redirect()->route('admin.upsells.index')
            ->with('success', 'Upsell item created successfully.');
    }

    public function edit(UpsellItem $upsell)
    {
        return view('admin.upsells.edit', compact('upsell'));
    }

    public function update(Request $request, UpsellItem $upsell)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'pricing_type'=> 'required|in:once,per_night,per_person',
            'icon'        => 'nullable|string|max:100',
            'category'    => 'required|in:transport,dining,wellness,experiences',
            'is_active'   => 'boolean'
        ]);

        if (!$request->has('is_active')) {
            $validated['is_active'] = 0;
        }

        $upsell->update($validated);

        return redirect()->route('admin.upsells.index')
            ->with('success', 'Upsell item updated successfully.');
    }

    public function destroy(UpsellItem $upsell)
    {
        $upsell->delete();
        return redirect()->route('admin.upsells.index')
            ->with('success', 'Upsell item deleted successfully.');
    }
}
