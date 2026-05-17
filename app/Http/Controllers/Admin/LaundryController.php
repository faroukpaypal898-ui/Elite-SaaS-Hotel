<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;

class LaundryController extends Controller
{
    public function index(Request $request)
    {
        $hotelId = auth()->user()->hotel_id;
        $query = ServiceRequest::ofType('laundry')
            ->forHotel($hotelId)
            ->with(['requester', 'assignee', 'room'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $internalRequests = $query->paginate(20, ['*'], 'internal_page');
        
        $batches = ServiceRequest::ofType('laundry_batch')
            ->forHotel($hotelId)
            ->with(['requester'])
            ->latest()
            ->paginate(10, ['*'], 'batch_page');

        $staff = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Laundry Manager'))
            ->get();

        $stats = [
            'pending'    => ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'open')->count(),
            'processing' => ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'in_progress')->count(),
            'delivered'  => ServiceRequest::ofType('laundry')->forHotel($hotelId)->where('status', 'resolved')->count(),
            'active_batches' => ServiceRequest::ofType('laundry_batch')->forHotel($hotelId)->whereIn('status', ['dispatched', 'processing'])->count(),
        ];

        return view('admin.laundry.index', compact('internalRequests', 'batches', 'staff', 'stats'));
    }

    public function create()
    {
        $hotelId = auth()->user()->hotel_id;
        $staff = User::where('hotel_id', $hotelId)
            ->whereHas('roles', fn($q) => $q->where('name', 'Laundry Manager'))
            ->get();
        $rooms = Room::where('hotel_id', $hotelId)->orderBy('name')->get();
        return view('admin.laundry.create', compact('staff', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                   => 'required|string|max:255',
            'description'             => 'nullable|string',
            'priority'                => 'required|in:low,normal,high,urgent',
            'room_id'                 => 'nullable|exists:rooms,id',
            'assigned_to'             => 'nullable|exists:users,id',
            'metadata.item_count'     => 'nullable|integer',
            'metadata.service_type'   => 'nullable|string',
            'metadata.delivery_date'  => 'nullable|date',
        ]);

        ServiceRequest::create([
            'hotel_id'     => auth()->user()->hotel_id,
            'branch_id'    => auth()->user()->branch_id,
            'type'         => 'laundry',
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'status'       => 'open',
            'room_id'      => $request->room_id,
            'assigned_to'  => $request->assigned_to,
            'requested_by' => auth()->id(),
            'metadata'     => [
                'item_count'    => $request->input('metadata.item_count'),
                'service_type'  => $request->input('metadata.service_type'),
                'delivery_date' => $request->input('metadata.delivery_date'),
            ],
        ]);

        return redirect()->route('admin.laundry.index')
            ->with('success', 'Laundry request submitted.');
    }
    
    public function createBatch()
    {
        return view('admin.laundry.create-batch');
    }
    
    public function storeBatch(Request $request)
    {
        $request->validate([
            'vendor_name'         => 'required|string|max:255',
            'item_count'          => 'required|integer|min:1',
            'estimated_cost'      => 'nullable|numeric|min:0',
            'expected_delivery'   => 'required|date|after_or_equal:today',
            'notes'               => 'nullable|string',
        ]);

        ServiceRequest::create([
            'hotel_id'     => auth()->user()->hotel_id,
            'branch_id'    => auth()->user()->branch_id,
            'type'         => 'laundry_batch',
            'title'        => 'Outsourced Batch: ' . $request->vendor_name,
            'description'  => $request->notes,
            'priority'     => 'normal',
            'status'       => 'dispatched',
            'requested_by' => auth()->id(),
            'metadata'     => [
                'vendor_name'       => $request->vendor_name,
                'item_count'        => $request->item_count,
                'estimated_cost'    => $request->estimated_cost,
                'expected_delivery' => $request->expected_delivery,
                'is_outsourced'     => true,
            ],
        ]);

        return redirect()->route('admin.laundry.index')
            ->with('success', 'Commercial laundry batch dispatched successfully.');
    }

    public function show(ServiceRequest $laundry)
    {
        $laundry->load(['requester', 'assignee', 'room']);
        return view('admin.laundry.show', compact('laundry'));
    }

    public function updateStatus(Request $request, ServiceRequest $laundry)
    {
        // Allow extended statuses for batches
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed,dispatched,processing,received']);
        $data = ['status' => $request->status];
        if ($request->status === 'resolved' || $request->status === 'received') {
            $data['resolved_at'] = now();
        }
        $laundry->update($data);
        return redirect()->back()->with('success', 'Status updated.');
    }

    public function linenTracking(Request $request)
    {
        $query = \App\Models\InventoryItem::isLaundryAsset();
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('category', 'like', '%' . $searchTerm . '%');
            });
        }

        $linenInventory = $query->paginate(10)->withQueryString();

        return view('admin.laundry.linen-tracking', compact('linenInventory'));
    }
}
