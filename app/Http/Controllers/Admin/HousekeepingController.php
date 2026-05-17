<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\ServiceRequest;
use App\Models\User;

class HousekeepingController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('housekeeping.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branch = current_branch();
        
        $query = Room::where('hotel_id', $hotelId)->with('branch');

        if ($branch) {
            $query->where('branch_id', $branch->id);
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('cleaning_status', $request->status);
        }

        $rooms = $query->paginate(20);
        $branches = \App\Models\Branch::where('hotel_id', $hotelId)->get();

        $housekeepersQuery = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Housekeeper'));
        
        if ($branch) {
            $housekeepersQuery->where('branch_id', $branch->id);
        }
        $housekeepers = $housekeepersQuery->get();

        $tasksQuery = ServiceRequest::where('hotel_id', $hotelId)
            ->where('type', 'cleaning')
            ->where('status', '!=', 'resolved')
            ->with(['assignee', 'room']);
            
        if ($branch) {
            $tasksQuery->where('branch_id', $branch->id);
        }
        $cleaningTasks = $tasksQuery->get();

        return view('admin.housekeeping.index', compact('rooms', 'branches', 'branch', 'housekeepers', 'cleaningTasks'));
    }

    public function updateStatus(Request $request, Room $room)
    {
        $this->authorize('housekeeping.update_status');
        $request->validate([
            'cleaning_status' => 'required|in:clean,dirty,maintenance,out_of_order',
        ]);

        $status = $request->cleaning_status;

        if ($status === 'clean') {
            $room->markAsClean();
        } elseif ($status === 'dirty') {
            $room->markAsDirty();
            $room->update(['cleaning_status' => 'dirty']);
        } elseif ($status === 'maintenance') {
            $room->putUnderMaintenance();
            $room->update(['cleaning_status' => 'maintenance']);
        } elseif ($status === 'out_of_order') {
            $room->putOutOfOrder('Flagged by housekeeping');
            $room->update(['cleaning_status' => 'maintenance']);
        }

        return redirect()->back()->with('success', 'Room status updated successfully.');
    }

    public function assignTask(Request $request, Room $room)
    {
        $this->authorize('housekeeping.assign');
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'priority'    => 'required|in:low,normal,high,urgent',
        ]);

        ServiceRequest::create([
            'hotel_id'     => $room->hotel_id,
            'branch_id'    => $room->branch_id,
            'type'         => 'cleaning',
            'title'        => 'Room Cleaning: ' . $room->name,
            'description'  => 'Standard room cleaning and inspection requested.',
            'priority'     => $request->priority,
            'status'       => 'open',
            'room_id'      => $room->id,
            'assigned_to'  => $request->assigned_to,
            'requested_by' => auth()->id(),
        ]);

        $room->update(['cleaning_status' => 'dirty']); // Ensure it's marked as dirty if cleaning is requested

        return redirect()->back()->with('success', 'Cleaning task assigned successfully.');
    }
    public function tasks(Request $request)
    {
        $this->authorize('housekeeping.view');
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        $branch = current_branch();

        $query = ServiceRequest::where('hotel_id', $hotelId)
            ->where('type', ServiceRequest::TYPE_CLEANING)
            ->with(['room', 'assignee', 'requester']);

        if ($branch) {
            $query->where('branch_id', $branch->id);
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('room', function($rq) use ($searchTerm) {
                      $rq->where('name', 'like', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('assignee', function($aq) use ($searchTerm) {
                      $aq->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $tasks = $query->latest()->paginate(20)->withQueryString();

        return view('admin.housekeeping.tasks', compact('tasks'));
    }

    public function storeLostFound(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:191',
            'room_id' => 'required|exists:rooms,id',
            'description' => 'nullable|string',
            'finder_name' => 'nullable|string',
            'storage_location' => 'nullable|string',
        ]);

        $room = Room::findOrFail($request->room_id);

        ServiceRequest::create([
            'hotel_id' => $room->hotel_id,
            'branch_id' => $room->branch_id,
            'type' => ServiceRequest::TYPE_LOST_FOUND,
            'title' => $request->title,
            'description' => $request->description,
            'room_id' => $room->id,
            'requested_by' => auth()->id(),
            'status' => ServiceRequest::STATUS_OPEN,
            'priority' => ServiceRequest::PRIORITY_NORMAL,
            'metadata' => [
                'finder_name' => $request->finder_name,
                'storage_location' => $request->storage_location,
                'reported_at' => now()->toDateTimeString(),
            ]
        ]);

        return redirect()->back()->with('success', 'Lost & Found item reported successfully.');
    }
}
