<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = SupportTicket::with(['hotel', 'user'])
                                ->search($request->search)
                                ->latest()
                                ->paginate(15);

        return view('admin.superadmin.support.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['messages.user', 'hotel', 'user']);
        return view('admin.superadmin.support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $request->validate(['message' => 'required|string']);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id'           => auth()->id(), // Super Admin ID
            'message'           => $request->message,
        ]);

        $ticket->update(['status' => 'pending']); // Status set to pending once admin replies

        return back()->with('success', 'Reply sent successfully.');
    }

    public function close(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Ticket closed successfully.');
    }
}
