<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class TriggerPaymentGateway implements ShouldQueue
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
        
        // Example decoupled logic for triggering payment processing asynchronously.
        // E.g., sending an invoice, preparing a Stripe Session, or awaiting a webhook.
        Log::info("Triggering Payment Gateway for Booking ID: {$booking->id}");
    }
}
