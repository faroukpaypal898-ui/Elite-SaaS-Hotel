<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChannelConnection;
use App\Models\Room;
use App\Jobs\Sync\PushAvailabilityToOTA;
use App\Jobs\Sync\PullOTABookings;
use Illuminate\Support\Facades\Auth;

class OTAChannelManagerController extends Controller
{
    public function index()
    {
        $hotelId = session('impersonating_hotel') ?? Auth::user()->hotel_id;
        $connections = ChannelConnection::with('roomMappings')->get();
        $rooms = Room::where('hotel_id', $hotelId)->get();

        return view('admin.channels.index', compact('connections', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'channel'  => 'required|in:booking_com,expedia,airbnb',
            'api_key'  => 'required|string',
        ]);

        $hotelId = session('impersonating_hotel') ?? Auth::user()->hotel_id;

        ChannelConnection::updateOrCreate(
            ['hotel_id' => $hotelId, 'channel' => $request->channel],
            [
                'api_key'     => $request->api_key,
                'credentials' => $request->only('property_id', 'partner_id'),
                'status'      => 'active',
            ]
        );

        return back()->with('success', ucfirst(str_replace('_', ' ', $request->channel)) . ' connected successfully!');
    }

    public function destroy(ChannelConnection $connection)
    {
        $connection->delete();
        return back()->with('success', 'Channel disconnected.');
    }

    public function manualSync(ChannelConnection $connection)
    {
        PullOTABookings::dispatch($connection->hotel_id);
        $connection->update(['last_sync_at' => now()]);

        return back()->with('success', 'Manual sync triggered for ' . $connection->channel . '.');
    }
}
