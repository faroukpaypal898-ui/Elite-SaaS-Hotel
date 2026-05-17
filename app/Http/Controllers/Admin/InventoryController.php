<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InventoryItem;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        if (!$hotelId) {
            return redirect()->route('admin.dashboard')->with('error', 'Please select a hotel first.');
        }

        $query = InventoryItem::query();
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('category', 'like', '%' . $searchTerm . '%');
            });
        }

        $items = $query->latest()->paginate(10)->withQueryString();
        $lowStockCount = InventoryItem::whereColumn('current_stock', '<=', 'min_stock_level')->count();
        $totalValuation = InventoryItem::sum(\DB::raw('current_stock * last_purchase_price'));
        $activeSuppliersCount = \App\Models\Supplier::count();
        
        return view('admin.inventory.index', compact('items', 'lowStockCount', 'totalValuation', 'activeSuppliersCount'));
    }

    public function create()
    {
        return view('admin.inventory.create');
    }

    public function store(Request $request)
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        if (!$hotelId) {
            return back()->withInput()->with('error', 'Hotel context is missing. Please select a hotel.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string',
            'category' => 'nullable|string',
            'current_stock' => 'nullable|numeric|min:0',
            'min_stock_level' => 'nullable|numeric|min:0',
            'last_purchase_price' => 'nullable|numeric|min:0',
        ]);

        try {
            InventoryItem::create($request->all() + ['hotel_id' => $hotelId]);
            return redirect()->route('admin.inventory.index')->with('success', __('inventory.success_added'));
        } catch (\Exception $e) {
            \Log::error('Inventory creation failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to add item: ' . $e->getMessage());
        }
    }

    public function edit(InventoryItem $inventory)
    {
        return view('admin.inventory.edit', ['item' => $inventory]);
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        $inventory->update($request->all());
        return redirect()->route('admin.inventory.index')->with('success', __('inventory.success_updated'));
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete();
        return redirect()->route('admin.inventory.index')->with('success', __('inventory.success_removed'));
    }
}
