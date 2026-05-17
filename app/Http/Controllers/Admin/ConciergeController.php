<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ConciergeController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage concierge');
    }

    public function index(Request $request)
    {
        $hotelId = auth()->user()->hotel_id;
        $query = ServiceRequest::ofType('concierge')
            ->forHotel($hotelId)
            ->with(['requester', 'assignee'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(20);
        $staff = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['Concierge', 'Guest Relations Manager']))
            ->get();

        $stats = [
            'open'        => ServiceRequest::ofType('concierge')->forHotel($hotelId)->where('status', 'open')->count(),
            'in_progress' => ServiceRequest::ofType('concierge')->forHotel($hotelId)->where('status', 'in_progress')->count(),
            'resolved'    => ServiceRequest::ofType('concierge')->forHotel($hotelId)->where('status', 'resolved')->count(),
        ];

        return view('admin.concierge.index', compact('requests', 'staff', 'stats'));
    }

    public function create()
    {
        $hotelId = auth()->user()->hotel_id;
        $staff = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['Concierge', 'Guest Relations Manager']))
            ->get();
        return view('admin.concierge.create', compact('staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                    => 'required|string|max:255',
            'description'              => 'nullable|string',
            'priority'                 => 'required|in:low,normal,high,urgent',
            'assigned_to'              => 'nullable|exists:users,id',
            'metadata.request_type'    => 'nullable|string',
            'metadata.guest_name'      => 'nullable|string',
            'metadata.booking_ref'     => 'nullable|string',
        ]);

        ServiceRequest::create([
            'hotel_id'     => auth()->user()->hotel_id,
            'branch_id'    => auth()->user()->branch_id,
            'type'         => 'concierge',
            'title'        => $validated['title'],
            'description'  => $validated['description'] ?? null,
            'priority'     => $validated['priority'],
            'status'       => 'open',
            'assigned_to'  => $validated['assigned_to'] ?? null,
            'requested_by' => auth()->id(),
            'metadata'     => [
                'request_type' => $request->input('metadata.request_type'),
                'guest_name'   => $request->input('metadata.guest_name'),
                'booking_ref'  => $request->input('metadata.booking_ref'),
            ],
        ]);

        return redirect()->route('admin.concierge.index')
            ->with('success', 'Guest request created successfully.');
    }

    public function show(ServiceRequest $concierge)
    {
        $concierge->load(['requester', 'assignee']);
        return view('admin.concierge.show', compact('concierge'));
    }

    public function updateStatus(Request $request, ServiceRequest $concierge)
    {
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $data = ['status' => $request->status];
        if ($request->status === 'resolved') $data['resolved_at'] = now();
        $concierge->update($data);
        return redirect()->back()->with('success', 'Status updated.');
    }
}
