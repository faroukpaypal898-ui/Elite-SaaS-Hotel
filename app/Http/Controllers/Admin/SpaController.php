<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class SpaController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage spa');
    }

    public function index(Request $request)
    {
        $hotelId = auth()->user()->hotel_id;
        $query = ServiceRequest::ofType('spa')
            ->forHotel($hotelId)
            ->with(['requester', 'assignee'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(20);
        $therapists = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Spa Manager'))
            ->get();

        $stats = [
            'scheduled' => ServiceRequest::ofType('spa')->forHotel($hotelId)->where('status', 'open')->count(),
            'in_session' => ServiceRequest::ofType('spa')->forHotel($hotelId)->where('status', 'in_progress')->count(),
            'completed'  => ServiceRequest::ofType('spa')->forHotel($hotelId)->where('status', 'resolved')->count(),
            'today'      => ServiceRequest::ofType('spa')->forHotel($hotelId)->whereDate('created_at', today())->count(),
        ];

        return view('admin.spa.index', compact('requests', 'therapists', 'stats'));
    }

    public function create()
    {
        $hotelId = auth()->user()->hotel_id;
        $therapists = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Spa Manager'))
            ->get();
        return view('admin.spa.create', compact('therapists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                      => 'required|string|max:255',
            'description'                => 'nullable|string',
            'priority'                   => 'required|in:low,normal,high,urgent',
            'assigned_to'                => 'nullable|exists:users,id',
            'metadata.treatment'         => 'nullable|string',
            'metadata.guest_name'        => 'nullable|string',
            'metadata.appointment_time'  => 'nullable|string',
            'metadata.duration'          => 'nullable|string',
        ]);

        ServiceRequest::create([
            'hotel_id'     => auth()->user()->hotel_id,
            'branch_id'    => auth()->user()->branch_id,
            'type'         => 'spa',
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'status'       => 'open',
            'assigned_to'  => $request->assigned_to,
            'requested_by' => auth()->id(),
            'metadata'     => [
                'treatment'        => $request->input('metadata.treatment'),
                'guest_name'       => $request->input('metadata.guest_name'),
                'appointment_time' => $request->input('metadata.appointment_time'),
                'duration'         => $request->input('metadata.duration'),
            ],
        ]);

        return redirect()->route('admin.spa.index')
            ->with('success', 'Spa appointment booked.');
    }

    public function show(ServiceRequest $spa)
    {
        $spa->load(['requester', 'assignee']);
        return view('admin.spa.show', compact('spa'));
    }

    public function updateStatus(Request $request, ServiceRequest $spa)
    {
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $data = ['status' => $request->status];
        if ($request->status === 'resolved') $data['resolved_at'] = now();
        $spa->update($data);
        return redirect()->back()->with('success', 'Status updated.');
    }
}
