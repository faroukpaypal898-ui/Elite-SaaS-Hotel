<?php

namespace App\Notifications\HR;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\PayrollRecord;
use App\Mail\HR\PayrollSlipMail;

class PayrollSlipNotification extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    public PayrollRecord $payroll;

    /**
     * Create a new notification instance.
     */
    public function __construct(PayrollRecord $payroll)
    {
        $this->payroll = $payroll;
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
        return (new PayrollSlipMail($this->payroll))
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
            'type' => 'payroll_slip',
            'title' => 'Payroll Slip Available',
            'message' => 'Your payroll slip for ' . $this->payroll->period_year . '-' . str_pad($this->payroll->period_month, 2, '0', STR_PAD_LEFT) . ' is now available.',
            'payroll_id' => $this->payroll->id,
            'url' => route('admin.hr.payroll.index')
        ];
    }
    
    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new PrivateChannel('hotel.' . $this->payroll->hotel_id);
    }
}
