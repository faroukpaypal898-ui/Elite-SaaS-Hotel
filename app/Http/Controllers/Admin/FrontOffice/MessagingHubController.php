<?php

namespace App\Http\Controllers\Admin\FrontOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GuestSession;
use App\Models\GuestMessage;
use Carbon\Carbon;
use App\Events\NewGuestMessage;

class MessagingHubController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('reservations.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branchId = auth()->user()->branch_id;

        // Fetch active sessions with recent activity
        $activeSessionsQuery = GuestSession::with(['booking.user', 'booking.variant.room'])
            ->where('hotel_id', $hotelId)
            ->where('expires_at', '>', now());
            
        if ($branchId) {
            $activeSessionsQuery->whereHas('booking', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        
        $activeSessions = $activeSessionsQuery->orderBy('last_activity_at', 'desc')->get();

        // If a specific session is requested, fetch its messages
        $activeSessionId = $request->get('session_id');
        $currentSession = null;
        $messages = collect();

        if ($activeSessionId) {
            $currentSession = GuestSession::with(['booking.user'])->where('hotel_id', $hotelId)->find($activeSessionId);
            if ($currentSession) {
                $messages = GuestMessage::where('guest_session_id', $currentSession->id)
                    ->orderBy('created_at', 'asc')
                    ->get();
                    
                // Mark unread messages as read
                GuestMessage::where('guest_session_id', $currentSession->id)
                    ->where('sender_type', 'guest')
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }
        } elseif ($activeSessions->isNotEmpty()) {
            // Default to first active session if none selected
            return redirect()->route('admin.front-office.messaging.index', ['session_id' => $activeSessions->first()->id]);
        }

        return view('admin.front-office.messaging.index', compact('activeSessions', 'currentSession', 'messages'));
    }

    public function reply(Request $request, GuestSession $session)
    {
        $this->authorize('reservations.view'); // Front office staff can reply
        
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $message = GuestMessage::create([
            'guest_session_id' => $session->id,
            'sender_type' => 'hotel',
            'message' => $request->message,
            'read_at' => now(), // Marked read by hotel since hotel sent it
        ]);

        $session->update(['last_activity_at' => now()]);

        // Broadcast to guest if Reverb is active
        if (class_exists(\App\Events\NewGuestMessage::class)) {
            broadcast(new NewGuestMessage($message))->toOthers();
        }

        return back()->with('success', 'Message sent.');
    }
}
