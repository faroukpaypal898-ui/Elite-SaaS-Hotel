<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::query();
        
        if ($request->has('search')) {
            $bookings = Booking::search($request->search);
        }
        
        return response()->json($bookings->paginate(20));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $booking->update(['status' => $request->status]);

        return response()->json(['message' => 'Booking status updated', 'booking' => $booking]);
    }
}
