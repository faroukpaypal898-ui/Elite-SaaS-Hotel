<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingCancellationRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;

    /**
     * Create a new notification instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Cancellation Request: ' . $this->booking->booking_number)
                    ->greeting('Hello Admin,')
                    ->line('A customer has requested to cancel their confirmed booking.')
                    ->line('Booking Reference: ' . $this->booking->booking_number)
                    ->line('Customer ID: ' . $this->booking->user_id)
                    ->action('View Booking Details', url('/admin/bookings'))
                    ->line('Please review their request in the admin panel.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cancellation_request',
            'title' => 'Cancellation Request',
            'message' => 'Customer requested cancellation for ' . $this->booking->booking_number,
            'booking_id' => $this->booking->id,
            'url' => route('admin.bookings.index')
        ];
    }
}
