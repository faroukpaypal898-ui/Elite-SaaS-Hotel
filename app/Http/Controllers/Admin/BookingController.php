<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\RoomVariant;
use App\Models\User;
use App\Models\Branch;
use App\Services\AccountingService;
use App\Services\LoyaltyService;
use App\Events\Booking\BookingCreated;
use App\Events\Financial\PaymentReceived;
use App\DTOs\FolioChargeDTO;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('reservations.view');
        $bookings = Booking::with(['user', 'variant.room', 'hotel', 'branch'])
            ->search($request->search)
            ->latest()
            ->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);
        
        $booking->load(['user', 'variant.room', 'hotel', 'branch', 'room', 'upsells', 'guestDocuments', 'serviceRequests.requester']);

        $groupBookings = Booking::with(['user', 'variant.room', 'hotel', 'branch'])
            ->where('booking_number', $booking->booking_number)
            ->get();
            
        return view('admin.bookings.show', compact('booking', 'groupBookings'));
    }

    public function calendar(Request $request)
    {
        $this->authorize('reservations.view');
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        $variants = RoomVariant::whereHas('room', function($q) use ($hotelId) {
            $q->where('hotel_id', $hotelId);
        })->with(['room', 'bookings' => function($q) use ($startDate, $endDate, $hotelId) {
            $q->where('hotel_id', $hotelId) // Double safety
              ->where(function($query) use ($startDate, $endDate) {
                  $query->whereBetween('check_in', [$startDate, $endDate])
                    ->orWhereBetween('check_out', [$startDate, $endDate])
                    ->orWhere(function($sq) use ($startDate, $endDate) {
                        $sq->where('check_in', '<=', $startDate)
                           ->where('check_out', '>=', $endDate);
                    });
              });
        }])->get();
        
        return view('admin.bookings.calendar', compact('variants', 'month', 'year', 'startDate', 'endDate'));
    }

    public function create()
    {
        $this->authorize('create', Booking::class);
        $hotelId = app('tenant')->id;
        // Scoped to current hotel only — prevents cross-tenant user exposure
        $users    = User::where('hotel_id', $hotelId)->get();
        $variants = RoomVariant::whereHas('room', function($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })->with('room')->get();
        $branches = Branch::where('hotel_id', $hotelId)->get();
        return view('admin.bookings.create', compact('users', 'variants', 'branches'));
    }

    public function store(Request $request, AccountingService $accounting, LoyaltyService $loyalty, \App\Services\AvailabilityService $availability)
    {
        $this->authorize('create', Booking::class);
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'room_variant_id' => 'required|exists:room_variants,id',
            'branch_id'       => 'required|exists:branches,id',
            'check_in'        => 'required|date|after_or_equal:today',
            'check_out'       => 'required|date|after:check_in',
            'status'          => 'required|in:pending,confirmed,cancelled,cancel_pending,completed',
            'payment_status'  => 'required|in:unpaid,paid',
        ]);

        $variantId = (int) $request->room_variant_id;
        $checkIn   = $request->check_in;
        $checkOut  = $request->check_out;

        // ✅ ATOMIC: Prevent race conditions even for manual admin bookings
        $booking = $availability->lockAndBook($variantId, $checkIn, $checkOut, function ($variant) use ($request, $accounting, $loyalty) {
            $pricingEngine = app(\App\Services\PricingEngine::class);
            $pricingResult = $pricingEngine->calculate($variant, $request->check_in, $request->check_out);
            
            $totalAmount = $pricingResult['final_total'];
            $hotel       = $variant->room->hotel;

            $booking = Booking::create([
                'booking_number'  => 'BK-' . strtoupper(Str::random(8)),
                'user_id'         => $request->user_id,
                'hotel_id'        => $hotel->id,
                'branch_id'       => $request->branch_id,
                'room_variant_id' => $request->room_variant_id,
                'check_in'        => $request->check_in,
                'check_out'       => $request->check_out,
                'total_amount'    => $totalAmount,
                'base_amount'     => $totalAmount, // Assuming base currency for manual admin bookings for now
                'currency_code'   => $hotel->currency ?? 'USD',
                'exchange_rate'   => 1,
                'price_breakdown' => $pricingResult['breakdown'], // ✅ FROZEN
                'price_frozen_at' => now(),
                'status'          => $request->status,
                'payment_status'  => $request->payment_status,
            ]);

            // Fire BookingCreated event - Listeners will handle revenue recognition, channel sync, etc.
            BookingCreated::dispatch($booking);

            if ($booking->payment_status === 'paid' && $booking->status !== 'cancelled') {
                PaymentReceived::dispatch($booking, (int) $totalAmount, 'cash');
            }

            return $booking;
        });

        if (!$booking) {
            return redirect()->back()->with('error', 'The room is no longer available for these dates.');
        }

        return redirect()->route('admin.bookings.index')->with('success', 'Manual booking created successfully.');
    }

    public function updateStatus(Request $request, Booking $booking, \App\Services\AccountingService $accounting, \App\Services\LoyaltyService $loyalty)
    {
        if ($request->status === 'cancelled') {
            $this->authorize('reservations.cancel');
        } else {
            $this->authorize('reservations.edit');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,cancel_pending,completed,checked_in',
            'payment_status' => 'nullable|in:unpaid,paid',
            'expected_version' => 'required|integer',
        ]);

        $affected = Booking::where('id', $booking->id)
            ->where('version', $request->expected_version)
            ->update([
                'status' => $request->status,
                'payment_status' => $request->payment_status ?? $booking->payment_status,
                'version' => $request->expected_version + 1,
            ]);

        if ($affected === 0) {
            return redirect()->back()->with('error', 'تم تعديل هذا الحجز من قبل مستخدم آخر. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
        }

        // Fire events for the single booking
        if ($request->status === 'confirmed') {
            BookingCreated::dispatch($booking);
        }

        if ($request->payment_status === 'paid' && $booking->payment_status !== 'paid') {
            PaymentReceived::dispatch($booking, (int) $booking->total_amount, 'cash');
        }

        $booking->user->notify(
            (new \App\Notifications\BookingStatusUpdatedNotification($booking))->onQueue('notifications')
        );

        return redirect()->back()->with('success', 'Booking status updated successfully.');
    }

    public function downloadDocument(\App\Models\GuestDocument $document)
    {
        // Security Check: Does the admin belong to the same hotel as the booking?
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        if ($document->booking->hotel_id !== $hotelId) {
            abort(403);
        }

        if (!\Storage::exists($document->file_path)) {
            abort(404);
        }

        return \Storage::download($document->file_path);
    }

    public function verifyDocument(\App\Models\GuestDocument $document)
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);
        if ($document->booking->hotel_id !== $hotelId) {
            abort(403);
        }

        $document->update(['is_verified' => true]);

        return redirect()->back()->with('success', 'Document verified successfully.');
    }

    public function edit(Booking $booking)
    {
        $this->authorize('update', $booking);
        $hotelId = app('tenant')->id;
        $hotelId = auth()->user()->hotel_id;
        $users    = User::where('hotel_id', $hotelId)->get();
        
        // Strictly filter variants to ONLY those in the current branch
        $variants = RoomVariant::where('hotel_id', $hotelId)
            ->where('branch_id', auth()->user()->branch_id)
            ->with('room')
            ->get();
            
        $branches = Branch::where('hotel_id', $hotelId)->get();
        return view('admin.bookings.edit', compact('booking', 'users', 'variants', 'branches'));
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);
        \Log::info('Update Booking Request Received:', $request->all());

        // For special requests update from show page
        if ($request->has('special_requests') && !$request->has('check_in')) {
             $request->validate(['expected_version' => 'required|integer']);

             $affected = Booking::where('id', $booking->id)
                 ->where('version', $request->expected_version)
                 ->update([
                     'special_requests' => $request->special_requests,
                     'version' => $request->expected_version + 1
                 ]);

             if ($affected === 0) {
                 return redirect()->back()->with('error', 'تم تعديل هذا الحجز من قبل مستخدم آخر. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
             }

             return redirect()->back()->with('success', 'Special requests updated.');
        }

        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'room_variant_id' => 'required|exists:room_variants,id',
            'branch_id'       => 'required|exists:branches,id',
            'check_in'        => 'required|date',
            'check_out'       => 'required|date|after:check_in',
            'status'          => 'required',
            'payment_status'  => 'required',
            'expected_version' => 'required|integer',
        ]);

        $variant = RoomVariant::findOrFail($request->room_variant_id);
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        if ($nights <= 0) $nights = 1;

        $totalPrice = $variant->price * $nights;

        $updateData = $request->only([
            'user_id', 'room_variant_id', 'branch_id', 'check_in', 'check_out', 'status', 'payment_status'
        ]);
        $updateData['total_amount'] = $totalPrice;
        $updateData['base_amount'] = $totalPrice;
        $updateData['version'] = $request->expected_version + 1;

        $affected = Booking::where('id', $booking->id)
            ->where('version', $request->expected_version)
            ->update($updateData);
        
        if ($affected === 0) {
            return redirect()->back()->with('error', 'تم تعديل هذا الحجز من قبل مستخدم آخر. يرجى تحديث الصفحة والمحاولة مرة أخرى.');
        }
        
        \Log::info('Booking Updated Successfully:', ['id' => $booking->id]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking updated successfully.');
    }

    public function postCharge(Request $request, Booking $booking, \App\Services\FolioService $folioService)
    {
        $this->authorize('finance.post_charge');

        $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|string'
        ]);

        // 1. Ensure Folio exists
        $folio = $folioService->openForBooking($booking);

        // 2. Post Charge via Service using DTO
        $folioService->postCharge(new FolioChargeDTO(
            folioId: $folio->id,
            chargeType: $request->type,
            description: $request->title,
            unitAmount: (int) round($request->amount * 100), // Convert to cents
            quantity: 1.0,
            postedBy: auth()->id()
        ));

        // 3. Fallback: Also create ServiceRequest for operational visibility (Housekeeping/Maintenance)
        // Only if it's a service-related charge
        if (in_array($request->type, ['cleaning', 'maintenance', 'laundry', 'minibar'])) {
            \App\Models\ServiceRequest::create([
                'hotel_id' => $booking->hotel_id,
                'branch_id' => $booking->branch_id,
                'room_id' => $booking->room_id,
                'booking_id' => $booking->id,
                'type' => $request->type,
                'title' => $request->title,
                'description' => 'Manual charge posted from Front Office',
                'actual_cost' => $request->amount,
                'status' => 'resolved',
                'priority' => 'normal',
                'requested_by' => auth()->id(),
                'resolved_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Charge posted to guest folio successfully.');
    }

    public function uploadDocument(Request $request, Booking $booking)
    {
        $request->validate([
            'document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'document_type' => 'required|string'
        ]);

        $path = $request->file('document')->store('guest_documents');

        $booking->guestDocuments()->create([
            'document_type' => $request->document_type,
            'file_path' => $path,
            'is_verified' => true, // Admin upload is considered verified
        ]);

        return redirect()->back()->with('success', 'Document uploaded and verified.');
    }
}
