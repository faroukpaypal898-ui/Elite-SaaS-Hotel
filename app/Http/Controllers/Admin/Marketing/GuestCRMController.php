<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuestCRMController extends Controller
{
    public function index()
    {
        // Get guests who have booked at this hotel
        $guests = User::whereHas('bookings', function($q) {
            $q->where('hotel_id', app('tenant')->id);
        })
        ->withCount(['bookings' => function($q) {
            $q->where('hotel_id', app('tenant')->id);
        }])
        ->withSum(['bookings' => function($q) {
            $q->where('hotel_id', app('tenant')->id);
        }], 'base_amount')
        ->orderByDesc('bookings_sum_base_amount')
        ->get();

        return view('admin.marketing.crm.index', compact('guests'));
    }

    public function show(User $guest)
    {
        $hotelId = app('tenant')->id;
        
        $bookings = Booking::where('user_id', $guest->id)
            ->where('hotel_id', $hotelId)
            ->with(['variant.room', 'coupon'])
            ->latest()
            ->get();

        $stats = [
            'total_stays' => $bookings->whereIn('status', ['confirmed', 'completed'])->count(),
            'total_spent' => $bookings->whereIn('status', ['confirmed', 'completed'])->sum('base_amount'),
            'loyalty_points' => $guest->loyalty_points_balance,
        ];

        return view('admin.marketing.crm.show', compact('guest', 'bookings', 'stats'));
    }
}
