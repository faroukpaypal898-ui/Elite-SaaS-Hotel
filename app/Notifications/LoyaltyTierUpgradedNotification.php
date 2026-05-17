<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoyaltyTierUpgradedNotification extends Notification
{
    use Queueable;

    protected $newTier;
    protected $oldTier;

    public function __construct($newTier, $oldTier)
    {
        $this->newTier = $newTier;
        $this->oldTier = $oldTier;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Congratulations! You\'ve reached ' . ucfirst($this->newTier) . ' Status')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('We are thrilled to inform you that you have been upgraded to the **' . ucfirst($this->newTier) . '** loyalty tier.')
                    ->line('Your loyalty and continued stays with us have earned you this exclusive status.')
                    ->line('You will now enjoy a higher points earning multiplier on all your future bookings.')
                    ->action('View Your Profile', url('/profile'))
                    ->line('Thank you for choosing us!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'   => 'Tier Upgrade: ' . ucfirst($this->newTier),
            'message' => 'Congratulations! You\'ve been upgraded from ' . ucfirst($this->oldTier) . ' to ' . ucfirst($this->newTier) . ' status.',
            'type'    => 'loyalty_upgrade',
            'tier'    => $this->newTier,
        ];
    }
}
