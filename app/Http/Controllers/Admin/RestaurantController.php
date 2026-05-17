<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::withCount('menuItems')->get();
        $activeOrdersCount = \App\Models\RestaurantOrder::where('status', 'pending')->count();
        $dailyRevenue = \App\Models\RestaurantOrder::whereDate('created_at', today())->sum('total_amount');
        
        return view('admin.restaurant.index', compact('restaurants', 'activeOrdersCount', 'dailyRevenue'));
    }

    public function create()
    {
        return view('admin.restaurant.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'branch_id' => 'nullable|exists:branches,id',
            'description' => 'nullable|string',
        ]);

        Restaurant::create([
            'hotel_id' => session('impersonating_hotel', auth()->user()->hotel_id),
            'branch_id' => $request->branch_id,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.restaurant.index')->with('success', 'Restaurant created successfully.');
    }

    public function edit(Restaurant $restaurant)
    {
        return view('admin.restaurant.edit', compact('restaurant'));
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'branch_id' => 'nullable|exists:branches,id',
            'description' => 'nullable|string',
        ]);

        $restaurant->update([
            'branch_id' => $request->branch_id,
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.restaurant.index')->with('success', 'Restaurant updated successfully.');
    }

    public function destroy(Restaurant $restaurant)
    {
        $restaurant->delete();
        return redirect()->route('admin.restaurant.index')->with('success', 'Restaurant deleted successfully.');
    }
}
