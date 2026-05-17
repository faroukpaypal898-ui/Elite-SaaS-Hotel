<?php

namespace App\Notifications\HR;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\LeaveRequest;
use App\Mail\HR\LeaveApprovalMail;

class LeaveApprovedNotification extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    public LeaveRequest $leaveRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(LeaveRequest $leaveRequest)
    {
        $this->leaveRequest = $leaveRequest;
        $this->queue = 'notifications';
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable)
    {
        return (new LeaveApprovalMail($this->leaveRequest))
            ->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'leave_approved',
            'title' => 'Leave Request Approved',
            'message' => 'Your leave request for ' . $this->leaveRequest->from_date->format('Y-m-d') . ' has been approved.',
            'leave_id' => $this->leaveRequest->id,
            'url' => route('admin.hr.leaves.index')
        ];
    }
    
    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new PrivateChannel('hotel.' . $this->leaveRequest->hotel_id);
    }
}
