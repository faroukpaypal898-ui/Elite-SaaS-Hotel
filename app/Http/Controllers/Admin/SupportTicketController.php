<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupportTicketController extends Controller
{
    public function index()
    {
        $hotelId = app('tenant')->id;
        $tickets = SupportTicket::where('hotel_id', $hotelId)
                                ->latest()
                                ->paginate(10);

        return view('admin.support.index', compact('tickets'));
    }

    public function create()
    {
        return view('admin.support.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'category'    => 'required|in:billing,technical,general',
            'priority'    => 'required|in:low,medium,high',
            'description' => 'required|string',
        ]);

        $ticket = SupportTicket::create([
            'ticket_number' => 'TKT-' . strtoupper(Str::random(8)),
            'user_id'       => auth()->id(),
            'hotel_id'      => app('tenant')->id,
            'subject'       => $request->subject,
            'category'      => $request->category,
            'priority'      => $request->priority,
            'status'        => 'open',
        ]);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id'           => auth()->id(),
            'message'           => $request->description,
        ]);

        return redirect()->route('admin.support.index')->with('success', 'Ticket created successfully.');
    }

    public function show(SupportTicket $ticket)
    {
        // Ensure user can only see their hotel's tickets
        if ($ticket->hotel_id !== app('tenant')->id) {
            abort(403);
        }

        $ticket->load('messages.user');
        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        // Ensure user can only reply to their hotel's tickets
        if ($ticket->hotel_id !== app('tenant')->id) {
            abort(403);
        }

        $request->validate(['message' => 'required|string']);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id'           => auth()->id(),
            'message'           => $request->message,
        ]);

        // Reopen ticket if it was closed
        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
        }

        return back()->with('success', 'Message sent successfully.');
    }
}
