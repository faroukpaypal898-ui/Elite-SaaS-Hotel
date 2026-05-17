<?php

declare(strict_types=1);

namespace App\Listeners\Financial;

use App\Events\Financial\PaymentReceived;
use App\Services\AccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * Reacts to payment events to record cash/bank entries.
 */
class ProcessPaymentEntry implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private readonly AccountingService $accountingService
    ) {}

    public function handle(PaymentReceived $event): void
    {
        try {
            // Per SSOT §7.1: DR 1010/1020 Cash/Bank, CR 1030 Guest A/R
            $this->accountingService->recordPayment(
                $event->booking,
                $event->amountInCents,
                $event->method
            );
        } catch (\Exception $e) {
            Log::error("Failed to record payment for booking #{$event->booking->booking_number}: " . $e->getMessage());
        }
    }
}
