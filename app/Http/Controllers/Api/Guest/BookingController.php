<?php

namespace App\Http\Controllers\Api\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->paginate(10);
        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        // Placeholder for booking creation logic
        return response()->json(['message' => 'Booking creation logic not yet implemented in API'], 501);
    }
}
