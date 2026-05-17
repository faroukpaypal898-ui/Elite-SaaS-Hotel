<?php

namespace App\Listeners;

use App\Events\EmployeeCheckedIn;
use App\Notifications\HR\LateArrivalNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyIfLate
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(EmployeeCheckedIn $event): void
    {
        $log = $event->log;

        if ($log->status === 'late') {
            $log->loadMissing('employee.user');
            $log->employee->user->notify(new LateArrivalNotification($log));
        }
    }
}
