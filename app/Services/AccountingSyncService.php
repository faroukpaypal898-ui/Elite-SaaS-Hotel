<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Expense;
use App\Models\JournalEntry;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class AccountingSyncService
{
    protected $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    /**
     * Sync all existing bookings and expenses into the accounting system.
     */
    public function syncAll()
    {
        $this->syncBookings();
        $this->syncExpenses();
    }

    /**
     * Sync bookings: confirmed status -> revenue, paid status -> cash payment.
     */
    public function syncBookings()
    {
        // Confirmed or completed bookings should have revenue recorded
        $bookings = Booking::whereIn('status', ['confirmed', 'completed', 'checked_in'])->get();

        foreach ($bookings as $booking) {
            try {
                $this->accountingService->recordBookingRevenue($booking);
                
                if ($booking->payment_status === 'paid') {
                    $this->accountingService->recordPayment($booking, 'cash'); // Defaulting to cash for sync
                }
            } catch (\Exception $e) {
                \Log::error("Failed to sync booking #{$booking->id}: " . $e->getMessage());
            }
        }
    }

    /**
     * Sync expenses.
     */
    public function syncExpenses()
    {
        $expenses = Expense::all();

        foreach ($expenses as $expense) {
            try {
                // Check if already has a journal entry
                if (!JournalEntry::where('reference_type', 'Expense')->where('reference_id', $expense->id)->exists()) {
                    $this->accountingService->recordExpense($expense);
                }
            } catch (\Exception $e) {
                \Log::error("Failed to sync expense #{$expense->id}: " . $e->getMessage());
            }
        }
    }
}
