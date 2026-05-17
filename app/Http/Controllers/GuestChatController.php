<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GuestMessage;
use App\Events\NewGuestMessage;

class GuestChatController extends Controller
{
    public function getMessages(Request $request, $token)
    {
        $session = $request->get('guest_session');
        
        $messages = GuestMessage::where('guest_session_id', $session->id)
            ->latest()
            ->paginate(50);

        return response()->json($messages);
    }

    public function sendMessage(Request $request, $token)
    {
        $session = $request->get('guest_session');

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = GuestMessage::create([
            'guest_session_id' => $session->id,
            'sender_type' => 'guest',
            'message' => $request->message,
        ]);

        broadcast(new NewGuestMessage($message))->toOthers();

        return response()->json($message, 201);
    }
}
