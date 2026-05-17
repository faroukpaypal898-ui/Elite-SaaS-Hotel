<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage security');
    }

    public function index(Request $request)
    {
        $hotelId = auth()->user()->hotel_id;
        $query = ServiceRequest::ofType('security')
            ->forHotel($hotelId)
            ->with(['requester', 'assignee'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $requests = $query->paginate(20);
        $officers = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Security Officer'))
            ->get();

        $stats = [
            'open'     => ServiceRequest::ofType('security')->forHotel($hotelId)->where('status', 'open')->count(),
            'urgent'   => ServiceRequest::ofType('security')->forHotel($hotelId)->where('priority', 'urgent')->count(),
            'resolved' => ServiceRequest::ofType('security')->forHotel($hotelId)->where('status', 'resolved')->count(),
            'today'    => ServiceRequest::ofType('security')->forHotel($hotelId)->whereDate('created_at', today())->count(),
        ];

        return view('admin.security.index', compact('requests', 'officers', 'stats'));
    }

    public function create()
    {
        $hotelId = auth()->user()->hotel_id;
        $officers = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Security Officer'))
            ->get();
        return view('admin.security.create', compact('officers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                   => 'required|string|max:255',
            'description'             => 'nullable|string',
            'priority'                => 'required|in:low,normal,high,urgent',
            'assigned_to'             => 'nullable|exists:users,id',
            'metadata.incident_type'  => 'nullable|string',
            'metadata.location'       => 'nullable|string',
        ]);

        ServiceRequest::create([
            'hotel_id'     => auth()->user()->hotel_id,
            'branch_id'    => auth()->user()->branch_id,
            'type'         => 'security',
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'status'       => 'open',
            'assigned_to'  => $request->assigned_to,
            'requested_by' => auth()->id(),
            'metadata'     => [
                'incident_type' => $request->input('metadata.incident_type'),
                'location'      => $request->input('metadata.location'),
            ],
        ]);

        return redirect()->route('admin.security.index')
            ->with('success', 'Incident report logged.');
    }

    public function show(ServiceRequest $security)
    {
        $security->load(['requester', 'assignee']);
        return view('admin.security.show', compact('security'));
    }

    public function updateStatus(Request $request, ServiceRequest $security)
    {
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $data = ['status' => $request->status];
        if ($request->status === 'resolved') $data['resolved_at'] = now();
        $security->update($data);
        return redirect()->back()->with('success', 'Status updated.');
    }
}
