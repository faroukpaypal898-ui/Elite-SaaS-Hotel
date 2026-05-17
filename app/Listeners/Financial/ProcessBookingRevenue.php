<?php

declare(strict_types=1);

namespace App\Listeners\Financial;

use App\Events\Booking\BookingCreated;
use App\Services\AccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * Reacts to new bookings to handle initial revenue recognition.
 */
class ProcessBookingRevenue implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly AccountingService $accountingService
    ) {}

    public function handle(BookingCreated $event): void
    {
        $booking = $event->booking;

        // If the booking is already confirmed, recognize revenue immediately
        // Per SSOT §7.1: DR 1030 Guest A/R, CR 4010 Room Revenue
        if ($booking->status === 'confirmed') {
            try {
                $this->accountingService->createBookingEntry($booking);
            } catch (\Exception $e) {
                Log::error("Failed to recognize revenue for booking #{$booking->booking_number}: " . $e->getMessage());
                // In production, we might want to alert the finance team
            }
        }
    }
}
