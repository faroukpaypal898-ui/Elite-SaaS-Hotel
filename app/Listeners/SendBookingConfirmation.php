<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\NewBookingNotification;

class SendBookingConfirmation implements ShouldQueue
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
        
        // Notify Admins
        $admins = User::role(['Hotel Admin', 'Branch Manager'])->get();
        if ($admins->count() > 0) {
            Notification::send($admins, new NewBookingNotification($booking));
        }

        // Send email to guest
        if ($booking->user && $booking->user->email) {
            \Illuminate\Support\Facades\Mail::to($booking->user->email)->send(new \App\Mail\BookingConfirmationMail($booking));
        }
    }
}
