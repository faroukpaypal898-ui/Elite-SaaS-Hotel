<?php

namespace App\Events\HR;

use App\Models\LeaveRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaveSubmitted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;

    public function __construct(LeaveRequest $request)
    {
        $this->request = $request;
    }
}
