<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class TaskStatusUpdated extends Notification
{
    use Queueable;

    protected $task;
    protected $updater;

    public function __construct($task, $updater)
    {
        $this->task = $task;
        $this->updater = $updater;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => 'Task Update: ' . $this->task->title,
            'message' => $this->updater->name . ' updated status to ' . strtoupper($this->task->status),
            'status' => $this->task->status,
            'link' => route('admin.tasks.index', ['subdomain' => $this->task->hotel->subdomain]),
            'icon' => 'fa-sync-alt',
            'type' => 'task_status_updated'
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
