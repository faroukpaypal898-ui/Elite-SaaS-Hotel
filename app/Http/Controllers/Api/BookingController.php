<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RoomVariant;
use Illuminate\Http\Request;
use App\Services\AvailabilityService;
use App\Services\PricingEngine;
use App\Events\BookingCreated;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with('variant.room')
            ->latest()
            ->get();
            
        return response()->json(['data' => $bookings]);
    }

    public function store(Request $request, AvailabilityService $availability, PricingEngine $pricingEngine)
    {
        $request->validate([
            'room_variant_id' => 'required|exists:room_variants,id',
            'check_in'        => 'required|date|after_or_equal:today',
            'check_out'       => 'required|date|after:check_in',
        ]);

        $variantId = (int) $request->room_variant_id;
        $checkIn   = $request->check_in;
        $checkOut  = $request->check_out;

        $booking = $availability->lockAndBook($variantId, $checkIn, $checkOut, function ($variant) use ($request, $pricingEngine, $checkIn, $checkOut) {
            
            $pricingResult = $pricingEngine->calculate($variant, $checkIn, $checkOut);
            
            $booking = Booking::create([
                'user_id'          => $request->user()->id,
                'hotel_id'         => $variant->hotel_id,
                'room_variant_id'  => $variant->id,
                'check_in'         => $checkIn,
                'check_out'        => $checkOut,
                'total_amount'     => $pricingResult['final_total'],
                'currency_code'    => 'USD', // Fallback
                'base_amount'      => $pricingResult['final_total'],
                'price_breakdown'  => $pricingResult['breakdown'],
                'status'           => 'pending',
                'payment_status'   => 'unpaid',
                'booking_number'   => 'API' . strtoupper(uniqid()),
                'special_requests' => $request->notes ?? '',
            ]);
            
            return $booking;
        });

        if (!$booking) {
            return response()->json(['message' => 'Room not available for selected dates'], 409);
        }

        BookingCreated::dispatch($booking);

        return response()->json([
            'id' => $booking->id,
            'status' => $booking->status,
            'total_price' => $booking->total_amount,
            'currency' => $booking->currency_code
        ], 201);
    }
    
    public function update(Request $request, Booking $booking)
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $booking->update($request->only('special_requests'));
        
        return response()->json(['data' => $booking]);
    }
    
    public function destroy(Booking $booking, \App\Services\RefundService $refundService)
    {
        if ($booking->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        // Automated refund process
        $refundDetails = $refundService->processRefund($booking);
        
        return response()->json([
            'message' => 'Booking cancelled successfully',
            'refund_percentage' => $refundDetails['percentage'],
            'refund_amount' => $refundDetails['amount']
        ]);
    }
}
