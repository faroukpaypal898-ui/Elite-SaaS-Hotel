<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoomVariant;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $hotelId = $request->user()->hotel_id;
        
        $rooms = RoomVariant::where('hotel_id', $hotelId)
            ->where('status', 1)
            ->with('room')
            ->get();
            
        return response()->json([
            'data' => $rooms
        ]);
    }
}
