<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class UpdateInventoryAvailability implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BookingCreated $event): void
    {
        $booking = $event->booking;

        // Logic to update caches or aggregate availability tables if necessary.
        // Currently, AvailabilityService queries real-time, but if we had a Redis cache,
        // this is where we invalidate or decrement available rooms.
        Log::info("Updating Inventory Availability for Variant ID: {$booking->room_variant_id}");
    }
}
