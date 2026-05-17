<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GuestDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CheckInController extends Controller
{
    /**
     * Show the self check-in form.
     */
    public function show(Booking $booking)
    {
        // Ensure the booking belongs to the current user or is valid for check-in
        if ($booking->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Booking is not ready for check-in.');
        }

        return view('guest.checkin.show', compact('booking'));
    }

    /**
     * Handle the check-in document upload and confirmation.
     */
    public function submit(Request $request, Booking $booking)
    {
        $request->validate([
            'document' => 'required|image|max:5120', // Max 5MB
            'document_type' => 'required|in:passport,id_card,drivers_license'
        ]);

        // 1. Upload Document
        $path = $request->file('document')->store('guest-documents/' . $booking->id, 'public');

        // 2. Save Document Record
        GuestDocument::create([
            'booking_id' => $booking->id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'is_verified' => false, // Will be verified by staff or AI
        ]);

        // 3. Update Booking Status (Self-Checked-In)
        $booking->update(['status' => 'checked_in_pending_verification']);

        return response()->json([
            'success' => true,
            'message' => 'Self check-in submitted successfully. Please wait for staff verification.'
        ]);
    }
}
