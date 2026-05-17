<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\MenuCategory;
use App\Models\MenuItem;

class MenuController extends Controller
{
    public function index(Restaurant $restaurant)
    {
        $categories = $restaurant->categories()->with('items')->get();
        return view('admin.restaurant.menu.index', compact('restaurant', 'categories'));
    }

    public function storeCategory(Request $request, Restaurant $restaurant)
    {
        $request->validate(['name' => 'required|string']);
        
        $restaurant->categories()->create([
            'name' => $request->name,
            'sort_order' => $restaurant->categories()->count() + 1
        ]);

        return back()->with('success', 'Category added.');
    }

    public function storeItem(Request $request, MenuCategory $category)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $category->items()->create($request->all());

        return back()->with('success', 'Menu item added.');
    }

    public function updateItem(Request $request, MenuItem $item)
    {
        $item->update($request->all());
        return back()->with('success', 'Item updated.');
    }

    public function destroyItem(MenuItem $item)
    {
        $item->delete();
        return back()->with('success', 'Item deleted.');
    }
}
