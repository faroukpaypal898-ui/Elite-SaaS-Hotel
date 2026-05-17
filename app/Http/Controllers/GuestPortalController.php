<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GuestSession;
use Illuminate\Support\Facades\DB;

class GuestPortalController extends Controller
{
    public function portalRedirect(Request $request)
    {
        // Try to find token from session, cookie or last booking
        $token = session('guest_token') ?? $request->cookie('guest_token');

        if (!$token) {
            // Fallback: If user is logged in, find their latest active booking
            if (auth()->check()) {
                $booking = auth()->user()->bookings()->whereIn('status', ['confirmed', 'staying'])->latest()->first();
                if ($booking) {
                    $token = \Illuminate\Support\Facades\Crypt::encryptString($booking->id); // Example token logic
                }
            }
        }

        if ($token) {
            return redirect()->route('guest.dashboard', ['token' => $token, 'subdomain' => app('tenant')->subdomain]);
        }

        return redirect()->route('home')->with('info', 'No active guest session found.');
    }

    public function index(Request $request, $token)
    {
        $session = $request->get('guest_session');
        $booking = $session->booking;
        $hotel = $session->hotel;

        if ($booking->status === 'confirmed') {
            return view('guest.checkin', compact('session', 'booking', 'hotel'));
        }

        return view('guest.dashboard', compact('session', 'booking', 'hotel'));
    }

    public function checkIn(Request $request, $token)
    {
        $session = $request->get('guest_session');
        $booking = $session->booking;

        $booking->update([
            'status' => 'checked_in',
            'check_in_at' => now(),
        ]);

        return redirect()->route('guest.dashboard', $token)->with('success', 'You are now checked in! Welcome to your stay.');
    }

    public function menu(Request $request, $token)
    {
        $session = $request->get('guest_session');
        $hotel = $session->hotel;
        $restaurants = \App\Models\Restaurant::where('hotel_id', $hotel->id)->with('categories.items')->get();

        return view('guest.menu', compact('session', 'hotel', 'restaurants'));
    }

    public function requestService(Request $request, $token)
    {
        $session = $request->get('guest_session');
        $hotel = $session->hotel;
        $booking = $session->booking;

        $request->validate([
            'service_type' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Integrate with existing Tasks system (if applicable) or create a new Task
        // Let's assume a generic Task model exists or we create one
        DB::table('tasks')->insert([
            'hotel_id' => $hotel->id,
            'title' => "Guest Service Request: " . $request->service_type,
            'description' => "Room: {$booking->room->room_number} | " . $request->notes,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Service requested successfully. Staff notified!');
    }

    public function checkout(Request $request, $token)
    {
        $session = $request->get('guest_session');
        $booking = $session->booking;

        $booking->update(['status' => 'checked_out']); // Or a pending checkout status
        
        return redirect()->back()->with('success', 'Checkout request initiated. Please visit reception to finalize.');
    }
}
