<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\Room;
use App\Models\EmployeeProfile;

class SearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $query = $request->get('q');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $hotelId = auth()->user()->hotel_id;

        $results = [];

        // 1. Search Bookings
        $bookings = Booking::with(['user', 'room'])
            ->where(function($q) use ($query) {
                $q->where('booking_number', 'like', "%$query%")
                  ->orWhereHas('user', function($qu) use ($query) {
                      $qu->where('name', 'like', "%$query%")
                        ->orWhere('email', 'like', "%$query%")
                        ->orWhere('phone', 'like', "%$query%");
                  });
            })
            ->limit(5)
            ->get();

        foreach ($bookings as $b) {
            $statusColor = match($b->status) {
                'confirmed' => 'text-emerald-500',
                'pending' => 'text-amber-500',
                'cancelled', 'cancel_pending' => 'text-rose-500',
                default => 'text-indigo-500'
            };
            
            $results[] = [
                'type'  => 'Booking (' . ucfirst($b->status) . ')',
                'title' => "#{$b->booking_number} - " . ($b->user->name ?? 'Guest') . " | {$b->check_in}",
                'url'   => route('admin.bookings.show', $b->id),
                'icon'  => 'fa-calendar-check',
                'color' => $statusColor
            ];
        }

        // 2. Search Guests (Standalone)
        $guests = User::guests()
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                  ->orWhere('email', 'like', "%$query%")
                  ->orWhere('phone', 'like', "%$query%");
            })
            ->limit(3)
            ->get();
            
        foreach ($guests as $g) {
            $results[] = [
                'type'  => 'Guest Profile',
                'title' => $g->name . ($g->phone ? " ({$g->phone})" : ''),
                'url'   => route('admin.customers.show', $g->id),
                'icon'  => 'fa-user-tag',
                'color' => 'text-blue-500'
            ];
        }

        // 3. Search Rooms
        $rooms = Room::with('branch')
            ->where('room_number', 'like', "%$query%")
            ->limit(4)
            ->get();

        foreach ($rooms as $r) {
            $statusIcon = $r->cleaning_status === 'clean' ? 'fa-check-circle' : 'fa-broom';
            $results[] = [
                'type'  => 'Room (' . ucfirst($r->cleaning_status) . ')',
                'title' => "Room {$r->room_number} ({$r->branch->name})",
                'url'   => route('admin.rooms.index', ['search' => $r->room_number]),
                'icon'  => $statusIcon,
                'color' => $r->cleaning_status === 'clean' ? 'text-emerald-500' : 'text-amber-500'
            ];
        }

        // 4. Search Employees
        $employees = EmployeeProfile::with('user')
            ->where('hotel_id', $hotelId)
            ->whereHas('user', function($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                  ->orWhere('email', 'like', "%$query%");
            })
            ->limit(3)
            ->get();

        foreach ($employees as $e) {
            $results[] = [
                'type'  => 'Employee (' . $e->department . ')',
                'title' => $e->user->name . " - {$e->job_title}",
                'url'   => route('admin.hr.employees.show', $e->id),
                'icon'  => 'fa-user-tie',
                'color' => 'text-purple-500'
            ];
        }

        return response()->json($results);
    }
}
