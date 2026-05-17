<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminderNotification extends Notification
{
    use Queueable;

    protected $booking;
    protected $amount;

    /**
     * Create a new notification instance.
     */
    public function __construct($booking, $amount)
    {
        $this->booking = $booking;
        $this->amount = $amount;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('booking.payment', ['subdomain' => $this->booking->branch->hotel->subdomain, 'booking' => $this->booking->id]);

        return (new MailMessage)
            ->subject('Payment Reminder - Booking #' . $this->booking->booking_number)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('This is a friendly reminder regarding your outstanding balance for booking #' . $this->booking->booking_number . '.')
            ->line('Total Outstanding: ' . branch_or_hotel('currency', 'USD') . ' ' . number_format($this->amount, 2))
            ->action('Complete Payment', $url)
            ->line('If you have already made the payment, please ignore this email.')
            ->line('Thank you for choosing our hotel!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'booking_number' => $this->booking->booking_number,
            'amount' => $this->amount,
            'message' => 'Payment reminder for booking #' . $this->booking->booking_number,
            'type' => 'payment_reminder',
        ];
    }
}
