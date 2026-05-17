<?php

namespace App\Notifications\HR;

use App\Models\AttendanceLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LateArrivalNotification extends Notification
{
    use Queueable;

    protected $log;

    /**
     * Create a new notification instance.
     */
    public function __construct(AttendanceLog $log)
    {
        $this->log = $log;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'hr_alert',
            'title' => 'Late Attendance Recorded',
            'message' => "You have been marked late for your shift on {$this->log->attendance_date->format('Y-m-d')}. Delay: {$this->log->late_minutes} minutes.",
            'log_id' => $this->log->id,
        ];
    }
}
