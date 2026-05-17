<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage events');
    }

    public function index(Request $request)
    {
        $hotelId = auth()->user()->hotel_id;
        $query = ServiceRequest::ofType('event')
            ->forHotel($hotelId)
            ->with(['requester', 'assignee'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(20);
        $coordinators = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Event Coordinator'))
            ->get();

        $stats = [
            'upcoming'  => ServiceRequest::ofType('event')->forHotel($hotelId)->where('status', 'open')->count(),
            'active'    => ServiceRequest::ofType('event')->forHotel($hotelId)->where('status', 'in_progress')->count(),
            'completed' => ServiceRequest::ofType('event')->forHotel($hotelId)->where('status', 'resolved')->count(),
            'this_week' => ServiceRequest::ofType('event')->forHotel($hotelId)
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        return view('admin.events.index', compact('requests', 'coordinators', 'stats'));
    }

    public function create()
    {
        $hotelId = auth()->user()->hotel_id;
        $coordinators = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Event Coordinator'))
            ->get();
        return view('admin.events.create', compact('coordinators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                    => 'required|string|max:255',
            'description'              => 'nullable|string',
            'priority'                 => 'required|in:low,normal,high,urgent',
            'assigned_to'              => 'nullable|exists:users,id',
            'metadata.event_type'      => 'nullable|string',
            'metadata.guest_count'     => 'nullable|integer',
            'metadata.venue'           => 'nullable|string',
            'metadata.event_date'      => 'nullable|date',
            'metadata.catering'        => 'nullable|string',
        ]);

        ServiceRequest::create([
            'hotel_id'     => auth()->user()->hotel_id,
            'branch_id'    => auth()->user()->branch_id,
            'type'         => 'event',
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'status'       => 'open',
            'assigned_to'  => $request->assigned_to,
            'requested_by' => auth()->id(),
            'metadata'     => [
                'event_type'  => $request->input('metadata.event_type'),
                'guest_count' => $request->input('metadata.guest_count'),
                'venue'       => $request->input('metadata.venue'),
                'event_date'  => $request->input('metadata.event_date'),
                'catering'    => $request->input('metadata.catering'),
            ],
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event booking created successfully.');
    }

    public function show(ServiceRequest $event)
    {
        $event->load(['requester', 'assignee']);
        return view('admin.events.show', compact('event'));
    }

    public function updateStatus(Request $request, ServiceRequest $event)
    {
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $data = ['status' => $request->status];
        if ($request->status === 'resolved') $data['resolved_at'] = now();
        $event->update($data);
        return redirect()->back()->with('success', 'Status updated.');
    }
}
