<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomVariant;
use Illuminate\Http\Request;

class RoomVariantController extends Controller
{
    public function store(Request $request, Room $room)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'capacity_adults' => 'required|integer|min:1',
            'capacity_children' => 'nullable|integer|min:0',
        ]);

        $room->variants()->create([
            'name'              => $request->name,
            'price'             => $request->price,
            'total_inventory'   => $request->total_inventory ?? 1,
            'capacity_adults'   => $request->capacity_adults,
            'capacity_children' => $request->capacity_children ?? 0,
            'hotel_id'          => $room->hotel_id, // Ensure hotel_id is inherited
            'status'            => true,
        ]);

        return redirect()->back()->with('success', 'Variant added successfully.');
    }

    public function destroy(RoomVariant $variant)
    {
        $variant->delete();
        return redirect()->back()->with('success', 'Variant deleted successfully.');
    }
}
