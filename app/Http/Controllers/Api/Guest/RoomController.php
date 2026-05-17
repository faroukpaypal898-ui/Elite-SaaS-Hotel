<?php

namespace App\Http\Controllers\Api\Guest;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::query();
        
        if ($request->has('search')) {
            // Using Scout Search if search term provided
            $rooms = Room::search($request->search);
        }

        return response()->json($rooms->paginate(20));
    }
}
