<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingStatusUpdatedNotification extends Notification implements ShouldQueue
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
        $status = ucfirst($this->booking->status);
        
        return (new MailMessage)
                    ->subject('Booking Status Updated: ' . $this->booking->booking_number)
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('The status of your booking #' . $this->booking->booking_number . ' has been updated to: ' . $status . '.')
                    ->line('Check-in: ' . $this->booking->check_in)
                    ->line('Check-out: ' . $this->booking->check_out)
                    ->action('View My Bookings', url('/my-account'))
                    ->line('Thank you for choosing Rixos Luxury Hotel!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'status_updated',
            'title' => 'Booking Status Updated',
            'message' => 'Your booking ' . $this->booking->booking_number . ' is now ' . $this->booking->status . '.',
            'booking_id' => $this->booking->id,
            'status' => $this->booking->status,
            'url' => url('/my-account')
        ];
    }
}
