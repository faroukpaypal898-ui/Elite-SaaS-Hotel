<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontOfficeController extends Controller
{
    public function dashboard(\App\Services\FrontOfficeService $foService)
    {
        $this->authorize('reservations.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branchId = auth()->user()->branch_id;

        $stats = $foService->getDashboardStats($hotelId, $branchId);

        return view('admin.front-office.dashboard', compact('stats'));
    }

    public function arrivals()
    {
        $this->authorize('reservations.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $today = now()->format('Y-m-d');

        $arrivals = Booking::with(['user', 'variant.room'])
            ->where('hotel_id', $hotelId)
            ->whereDate('check_in', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()
            ->paginate(15);

        return view('admin.front-office.arrivals', compact('arrivals'));
    }

    public function departures()
    {
        $this->authorize('reservations.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $today = now()->format('Y-m-d');

        $departures = Booking::with(['user', 'variant.room'])
            ->where('hotel_id', $hotelId)
            ->whereDate('check_out', $today)
            ->where('status', 'checked_in')
            ->latest()
            ->paginate(15);

        return view('admin.front-office.departures', compact('departures'));
    }

    public function inHouse()
    {
        $this->authorize('reservations.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        $guests = Booking::with(['user', 'variant.room'])
            ->where('hotel_id', $hotelId)
            ->where('status', 'checked_in')
            ->latest()
            ->paginate(15);

        return view('admin.front-office.in-house', compact('guests'));
    }

    public function roomStatus()
    {
        $this->authorize('rooms.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        $rooms = Room::where('hotel_id', $hotelId)
            ->orderBy('name')
            ->get();

        return view('admin.front-office.room-status', compact('rooms'));
    }

    public function checkIn(Booking $booking, \App\Services\FolioService $folioService, Request $request)
    {
        $this->authorize('check_in', $booking);
        
        $request->validate(['expected_version' => 'required|integer']);

        $affected = Booking::where('id', $booking->id)
            ->where('version', $request->expected_version)
            ->update([
                'status' => 'checked_in',
                'version' => $request->expected_version + 1
            ]);

        if ($affected === 0) {
            return back()->with('error', 'تم تعديل هذا الحجز من قبل مستخدم آخر. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
        }
        
        // 1. Resolve Room
        $room = Room::where('id', $booking->variant->room_id)->first();

        if ($room) {
            // 2. Transition Room State
            $room->setPmsStatus(\App\Models\Enums\RoomStatus::OCCUPIED_CLEAN, "Guest check-in: {$booking->booking_number}");
        }

        // 3. Open Guest Folio
        $folioService->openForBooking($booking);

        return back()->with('success', "Guest {$booking->user->name} checked in successfully. Folio opened.");
    }

    public function checkOut(Booking $booking, \App\Services\FolioService $folioService, Request $request)
    {
        $this->authorize('check_out', $booking);

        $request->validate(['expected_version' => 'required|integer']);

        $affected = Booking::where('id', $booking->id)
            ->where('version', $request->expected_version)
            ->update([
                'status' => 'completed',
                'payment_status' => 'paid',
                'version' => $request->expected_version + 1
            ]);

        if ($affected === 0) {
            return back()->with('error', 'تم تعديل هذا الحجز من قبل مستخدم آخر. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
        }
        
        // 1. Resolve Room
        $room = Room::where('id', $booking->variant->room_id)->first();

        if ($room) {
            // 2. Transition Room State to Dirty for Housekeeping
            $room->setPmsStatus(\App\Models\Enums\RoomStatus::VACANT_DIRTY, "Guest check-out: {$booking->booking_number}");
        }

        // 3. Close Folio
        if ($booking->folio) {
            $folioService->close($booking->folio);
        }

        return back()->with('success', "Guest {$booking->user->name} has been checked out. Folio closed. Room is now marked for cleaning.");
    }

    public function updateRoomStatus(Room $room, Request $request)
    {
        $this->authorize('rooms.override_status');
        $request->validate([
            'pms_status' => 'required|string'
        ]);

        $targetStatus = \App\Models\Enums\RoomStatus::from($request->pms_status);
        
        // Admin override uses forceTransition to allow any state change from dashboard
        app(\App\Services\RoomStateService::class)->forceTransition(
            $room, 
            $targetStatus, 
            "Manual status override from Front Office Dashboard", 
            auth()->id()
        );

        return back()->with('success', "Room {$room->name} status updated to {$targetStatus->label()}.");
    }
}
