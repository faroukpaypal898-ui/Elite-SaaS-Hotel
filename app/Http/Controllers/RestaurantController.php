<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\FrontendController;

class RestaurantController extends FrontendController
{
    public function index()
    {
        $branch = current_branch();
        $hotel = current_tenant();

        $query = Restaurant::where('is_active', true);

        if ($branch) {
            $query->where('branch_id', $branch->id);
        }

        $restaurants = $query->latest()->get();

        return $this->themeView('dining.index', 'dining.index', compact('restaurants'));
    }

    public function show(Request $request, $param1, $param2 = null)
    {
        // Resolve restaurant: if param2 exists, param1 is branch slug, param2 is restaurant.
        // Otherwise, param1 is restaurant.
        $restaurant = $param2 ?? $param1;

        if (!($restaurant instanceof Restaurant)) {
            $restaurant = Restaurant::where('slug', $restaurant)->firstOrFail();
        }
        // Ensure restaurant belongs to current hotel/branch
        $hotel = current_tenant();
        $branch = current_branch();

        if ($restaurant->hotel_id !== $hotel->id) {
            abort(404);
        }

        if ($branch && $restaurant->branch_id !== $branch->id) {
            abort(404);
        }

        if (!$restaurant->is_active) {
            abort(404);
        }

        $restaurant->load(['categories.menuItems' => function($q) {
            $q->where('is_available', true);
        }]);

        return $this->themeView('dining.show', 'dining.show', compact('restaurant'));
    }
}
