<?php

namespace App\Events\HR;

use App\Models\PayrollRecord;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PayrollApproved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $payroll;

    public function __construct(PayrollRecord $payroll)
    {
        $this->payroll = $payroll;
    }
}
