<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage maintenance');
    }

    public function index(Request $request)
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branch = current_branch();

        $query = ServiceRequest::ofType('maintenance')
            ->forHotel($hotelId)
            ->with(['requester', 'assignee', 'room'])
            ->latest();

        if ($branch) {
            $query->where('branch_id', $branch->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('room', function($rq) use ($searchTerm) {
                      $rq->where('name', 'like', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('requester', function($uq) use ($searchTerm) {
                      $uq->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $requests   = $query->paginate(20)->withQueryString();
        
        $techQuery = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Maintenance Technician'));
        if ($branch) {
            $techQuery->where('branch_id', $branch->id);
        }
        $technicians = $techQuery->get();
        
        $roomsQuery = Room::where('hotel_id', $hotelId);
        if ($branch) {
            $roomsQuery->where('branch_id', $branch->id);
        }
        $rooms = $roomsQuery->get();

        $statsQuery = ServiceRequest::ofType('maintenance')->forHotel($hotelId);
        if ($branch) {
            $statsQuery->where('branch_id', $branch->id);
        }
        
        $stats = [
            'open'        => (clone $statsQuery)->where('status', 'open')->count(),
            'in_progress' => (clone $statsQuery)->where('status', 'in_progress')->count(),
            'resolved'    => (clone $statsQuery)->where('status', 'resolved')->count(),
            'urgent'      => (clone $statsQuery)->where('priority', 'urgent')->count(),
        ];

        return view('admin.maintenance.index', compact('requests', 'technicians', 'rooms', 'stats', 'branch'));
    }

    public function create()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branch = current_branch();

        $techQuery = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Maintenance Technician'));
        if ($branch) {
            $techQuery->where('branch_id', $branch->id);
        }
        $technicians = $techQuery->get();

        $roomsQuery = Room::where('hotel_id', $hotelId)->orderBy('name');
        if ($branch) {
            $roomsQuery->where('branch_id', $branch->id);
        }
        $rooms = $roomsQuery->get();

        return view('admin.maintenance.create', compact('technicians', 'rooms', 'branch'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,normal,high,urgent',
            'room_id'     => 'nullable|exists:rooms,id',
            'assigned_to' => 'nullable|exists:users,id',
            'metadata.issue_type' => 'nullable|string',
            'metadata.location'   => 'nullable|string',
        ]);

        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branchId = current_branch()?->id;

        // If a room is selected, inherit its hotel and branch to ensure data consistency
        if (!empty($validated['room_id'])) {
            $room = Room::find($validated['room_id']);
            if ($room) {
                $hotelId = $room->hotel_id;
                $branchId = $room->branch_id;
                
                // Automatically set room to maintenance status
                $room->putUnderMaintenance();
                $room->update(['cleaning_status' => 'maintenance']);
            }
        }

        ServiceRequest::create([
            'hotel_id'     => $hotelId,
            'branch_id'    => $branchId,
            'type'         => 'maintenance',
            'title'        => $validated['title'],
            'description'  => $validated['description'] ?? null,
            'priority'     => $validated['priority'],
            'status'       => 'open',
            'room_id'      => $validated['room_id'] ?? null,
            'assigned_to'  => $validated['assigned_to'] ?? null,
            'requested_by' => auth()->id(),
            'metadata'     => [
                'issue_type' => $request->input('metadata.issue_type'),
                'location'   => $request->input('metadata.location'),
            ],
        ]);

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Maintenance request created successfully.');
    }

    public function show(ServiceRequest $maintenance)
    {
        $maintenance->load(['requester', 'assignee', 'room']);
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        
        $techQuery = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Maintenance Technician'));
            
        if ($maintenance->branch_id) {
            $techQuery->where('branch_id', $maintenance->branch_id);
        }
        
        $technicians = $techQuery->get();
        return view('admin.maintenance.show', compact('maintenance', 'technicians'));
    }

    public function updateStatus(Request $request, ServiceRequest $maintenance)
    {
        $request->validate([
            'status'      => 'required|in:open,in_progress,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $data = ['status' => $request->status];
        if ($request->filled('assigned_to')) {
            $data['assigned_to'] = $request->assigned_to;
        }
        if ($request->status === 'resolved') {
            $data['resolved_at'] = now();
        }

        $maintenance->update($data);
        return redirect()->back()->with('success', 'Status updated.');
    }
}
