<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Room;
use App\Models\RoomVariant;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::with('variants')
            ->search($request->search)
            ->latest()
            ->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $hotelId = app('tenant')->id;
        $branches = \App\Models\Branch::where('hotel_id', $hotelId)->get();
        $amenities = \App\Models\Amenity::orderBy('name')->get();
        return view('admin.rooms.create', compact('branches', 'amenities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric',
            'branch_id' => 'required|exists:branches,id',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'main_image' => 'nullable|image|max:2048',
            'gallery.*'  => 'nullable|image|max:2048',
        ]);
        
        $hotel = app('tenant');
        
        if ($hotel && !$hotel->canAddRoom()) {
            return redirect()->back()->with('error', 'You have reached the maximum number of rooms allowed for your plan (' . $hotel->maxRooms() . '). Please upgrade your plan.');
        }

        $data = [
            'name'        => $request->name,
            'slug'        => Str::slug($request->name) . '-' . uniqid(),
            'description' => $request->description,
            'status'      => true,
            'hotel_id'    => $hotel->id,
            'branch_id'   => $request->branch_id,
        ];

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('rooms', 'public');
        }

        $room = Room::create($data);

        if ($request->has('amenities')) {
            $room->amenities()->sync($request->amenities);
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $path = $image->store('rooms/gallery', 'public');
                $room->images()->create(['image_path' => $path]);
            }
        }

        // Create a default variant
        $room->variants()->create([
            'name'            => 'Standard',
            'price'           => $request->base_price,
            'capacity_adults' => 2,
            'status'          => true,
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully with imagery.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Room $room)
    {
        $room->load('images', 'amenities');
        $hotelId = app('tenant')->id;
        $branches = \App\Models\Branch::where('hotel_id', $hotelId)->get();
        $amenities = \App\Models\Amenity::orderBy('name')->get();
        return view('admin.rooms.edit', compact('room', 'branches', 'amenities'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'branch_id'   => 'required|exists:branches,id',
            'amenities'   => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'main_image'  => 'nullable|image|max:2048',
            'gallery.*'   => 'nullable|image|max:2048',
        ]);

        $data = [
            'name'        => $request->name,
            'slug'        => Str::slug($request->name) . '-' . uniqid(),
            'description' => $request->description,
            'branch_id'   => $request->branch_id,
        ];

        if ($request->hasFile('main_image')) {
            if ($room->main_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($room->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('rooms', 'public');
        }

        $room->update($data);

        if ($request->has('amenities')) {
            $room->amenities()->sync($request->amenities);
        } else {
            $room->amenities()->detach();
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $path = $image->store('rooms/gallery', 'public');
                $room->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully.');
    }

    public function destroyImage(Room $room, \App\Models\RoomImage $image)
    {
        if ($image->room_id !== $room->id) {
            abort(403);
        }

        // Delete from storage
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        
        // Delete from DB
        $image->delete();

        return redirect()->back()->with('success', 'Image removed from gallery.');
    }
}
