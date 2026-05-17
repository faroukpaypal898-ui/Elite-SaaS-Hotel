<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrivacyPolicy;
use Illuminate\Support\Facades\Response;

class PrivacyController extends Controller
{
    public function showPolicy(Request $request)
    {
        $hotelId = app()->bound('tenant') ? app('tenant')->id : 1;
        $policy = PrivacyPolicy::where('hotel_id', $hotelId)->where('is_active', true)->first();

        return view('privacy.show', compact('policy'));
    }

    public function downloadData(Request $request)
    {
        $user = auth()->user();
        if (!$user) return back();

        $data = [
            'user' => $user->only(['name', 'email', 'phone']),
            'bookings' => $user->bookings()->with('room')->get()->map(fn($b) => [
                'id' => $b->id,
                'room' => $b->room->room_number,
                'check_in' => $b->check_in,
                'check_out' => $b->check_out,
                'status' => $b->status
            ]),
        ];

        return Response::json($data, 200, [
            'Content-Disposition' => 'attachment; filename="personal_data.json"',
        ]);
    }
}
