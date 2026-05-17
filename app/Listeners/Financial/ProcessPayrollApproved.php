<?php

declare(strict_types=1);

namespace App\Listeners\Financial;

use App\Events\HR\PayrollApproved;
use App\Services\AccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * Reacts to payroll approval to record accounting entries.
 */
class ProcessPayrollApproved implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly AccountingService $accountingService
    ) {}

    public function handle(PayrollApproved $event): void
    {
        try {
            // Per SSOT §7.1: DR 5010 Salaries Expense, CR 2020 Salaries Payable
            $this->accountingService->postPayrollEntry($event->payroll);
        } catch (\Exception $e) {
            Log::error("Failed to record payroll entry for record #{$event->payroll->id}: " . $e->getMessage());
        }
    }
}
