<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class NewBookingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;

    /**
     * Create a new notification instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
        $this->queue = 'notifications';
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
                    ->subject('New Booking Received: ' . $this->booking->booking_number)
                    ->greeting('Hello Admin,')
                    ->line('A new booking has been made.')
                    ->line('Booking Reference: ' . $this->booking->booking_number)
                    ->line('Check-in: ' . $this->booking->check_in)
                    ->line('Check-out: ' . $this->booking->check_out)
                    ->line('Total Amount: $' . number_format($this->booking->total_amount, 2))
                    ->action('View Booking', url('/admin/bookings'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_booking',
            'title' => 'New Booking Received',
            'message' => 'Booking ' . $this->booking->booking_number . ' was made successfully.',
            'booking_id' => $this->booking->id,
            'amount' => $this->booking->total_amount,
            'url' => route('admin.bookings.index', ['subdomain' => $this->booking->hotel->subdomain])
        ];
    }
}
