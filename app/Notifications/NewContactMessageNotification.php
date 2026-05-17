<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $contactData;

    /**
     * Create a new notification instance.
     */
    public function __construct(array $contactData)
    {
        $this->contactData = $contactData;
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
        $subject = $this->contactData['subject'] ?? 'No Subject provided';
        return (new MailMessage)
                    ->subject('New Contact Form Submission: ' . $subject)
                    ->greeting('Hello Admin,')
                    ->line('You have received a new message from the contact form.')
                    ->line('Name: ' . $this->contactData['name'])
                    ->line('Email: ' . $this->contactData['email'])
                    ->line('Phone: ' . $this->contactData['phone'])
                    ->line('Message: ' . $this->contactData['message']);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $subject = $this->contactData['subject'] ?? 'New Message';
        return [
            'type' => 'contact_message',
            'title' => 'New Contact Message',
            'message' => '[' . $this->contactData['name'] . '] ' . \Illuminate\Support\Str::limit($this->contactData['message'], 30),
            'email' => $this->contactData['email'],
            'url' => null // Admin can just view notifications list
        ];
    }
}
