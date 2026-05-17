<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Channel;
use App\Models\RoomMapping;
use App\Models\RoomVariant;
use App\Models\HotelChannelSetting;

class ChannelManagerController extends Controller
{
    public function index()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $channels = Channel::where('is_active', true)->get();
        $mappings = RoomMapping::where('hotel_id', $hotelId)->with(['variant.room', 'channel'])->get();
        $variants = RoomVariant::where('hotel_id', $hotelId)->with('room')->get();
        $settings = HotelChannelSetting::where('hotel_id', $hotelId)->get()->keyBy('channel_id');

        return view('admin.channel-manager.index', compact('channels', 'mappings', 'variants', 'settings'));
    }

    public function updateChannelSettings(Request $request)
    {
        $request->validate([
            'channel_id'       => 'required|exists:channels,id',
            'channel_hotel_id' => 'required|string',
        ]);

        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        HotelChannelSetting::updateOrCreate(
            ['hotel_id' => $hotelId, 'channel_id' => $request->channel_id],
            ['channel_hotel_id' => $request->channel_hotel_id, 'is_connected' => true]
        );

        return redirect()->back()->with('success', 'Channel connection settings saved.');
    }

    public function storeMapping(Request $request)
    {
        $request->validate([
            'room_variant_id'  => 'required|exists:room_variants,id',
            'channel_id'       => 'required|exists:channels,id',
            'external_room_id' => 'required|string',
            'external_rate_id' => 'nullable|string',
        ]);

        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        RoomMapping::updateOrCreate(
            [
                'hotel_id'        => $hotelId,
                'room_variant_id' => $request->room_variant_id,
                'channel_id'      => $request->channel_id,
            ],
            [
                'external_room_id' => $request->external_room_id,
                'external_rate_id' => $request->external_rate_id,
                'sync_active'      => true,
            ]
        );

        return redirect()->back()->with('success', 'Room mapping updated. System will now sync availability with the channel.');
    }

    public function destroyMapping(RoomMapping $mapping)
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        if ($mapping->hotel_id !== $hotelId) {
            abort(403);
        }

        $mapping->delete();
        return redirect()->back()->with('success', 'Mapping removed.');
    }
}
