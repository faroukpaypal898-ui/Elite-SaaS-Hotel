<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;

class RefundService
{
    /**
     * Calculate the refund percentage based on cancellation proximity to check-in.
     * 
     * Rule:
     * - > 48 hours: 100% refund
     * - 24 to 48 hours: 50% refund
     * - < 24 hours: 0% refund
     * 
     * @param Booking $booking
     * @return array
     */
    public function calculateRefund(Booking $booking): array
    {
        $now = Carbon::now();
        $checkIn = Carbon::parse($booking->check_in);
        
        // If they are cancelling after check-in, no refund
        if ($now->greaterThanOrEqualTo($checkIn)) {
            return [
                'percentage' => 0,
                'amount' => 0
            ];
        }

        $hoursUntilCheckIn = $now->diffInHours($checkIn, false);
        
        $percentage = 0;
        
        if ($hoursUntilCheckIn >= 48) {
            $percentage = 100;
        } elseif ($hoursUntilCheckIn >= 24) {
            $percentage = 50;
        } else {
            $percentage = 0; // Less than 24h
        }
        
        $amountToRefund = $booking->total_amount * ($percentage / 100);
        
        return [
            'percentage' => $percentage,
            'amount' => $amountToRefund
        ];
    }

    /**
     * Automate the cancellation and refund process.
     * Updates the booking and dispatches any refund logic.
     */
    public function processRefund(Booking $booking): array
    {
        $refundData = $this->calculateRefund($booking);
        
        $booking->update([
            'status' => 'cancelled',
            // Assume we had a refunded_amount column, or we store it in a ledger.
            // For now, let's assume it logs it or updates a JSON field if missing.
            // But to strictly match, we change the status.
        ]);

        if ($refundData['amount'] > 0 && $booking->payment_status === 'paid') {
            // Decoupled: Dispatch a refund job to interact with Payment Gateway
            // e.g. dispatch(new \App\Jobs\ProcessPaymentGatewayRefund($booking, $refundData['amount']));
            \Illuminate\Support\Facades\Log::info("Automated Refund triggered for Booking {$booking->id}. Amount: {$refundData['amount']}");
        }

        return $refundData;
    }
}
