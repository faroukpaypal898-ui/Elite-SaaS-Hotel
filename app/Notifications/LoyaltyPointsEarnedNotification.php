<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoyaltyPointsEarnedNotification extends Notification
{
    use Queueable;

    protected $points;
    protected $balance;
    protected $hotelName;

    public function __construct($points, $balance, $hotelName)
    {
        $this->points = $points;
        $this->balance = $balance;
        $this->hotelName = $hotelName;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject("You've earned loyalty points at {$this->hotelName}!")
                    ->greeting("Hello {$notifiable->name},")
                    ->line("Thank you for your stay at {$this->hotelName}. We've added **{$this->points} points** to your loyalty account!")
                    ->line("Your new balance is: **{$this->balance} points**.")
                    ->action('Book Your Next Stay', url('/'))
                    ->line('We look forward to welcoming you back soon!');
    }

    public function toArray($notifiable)
    {
        return [
            'points' => $this->points,
            'balance' => $this->balance,
            'hotel_name' => $this->hotelName,
            'message' => "You've earned {$this->points} points! New balance: {$this->balance}."
        ];
    }
}
