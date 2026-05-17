<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateJournalEntryDTO;
use App\DTOs\LedgerLineDTO;
use App\Models\Account;
use App\Models\Booking;
use App\Models\Expense;
use App\Models\JournalEntry;
use App\Models\PayrollRecord;
use App\Services\JournalEntryService;
use Illuminate\Support\Facades\Log;

/**
 * AccountingService — The ONLY gateway for financial postings.
 *
 * Every module that generates financial transactions communicates
 * through this service. It delegates journal creation to JournalEntryService
 * which enforces the 5 Financial Integrity Rules.
 *
 * Architecture Alignment (projectArchitecture.md §7.1):
 *   Booking Module  ──► AccountingService.createBookingEntry()
 *   Payment Module  ──► AccountingService.recordPayment()
 *   Checkout Module ──► AccountingService.closeGuestFolio()
 *   F&B Module      ──► AccountingService.chargeToFolio() / postSalesEntry()
 *   HR/Payroll      ──► AccountingService.postPayrollEntry()
 *   Procurement     ──► AccountingService.postPurchaseEntry()
 *   Night Audit     ──► AccountingService.postNightlyRoomCharges()
 *
 * @see \App\Services\JournalEntryService
 */
class AccountingService
{
    public function __construct(
        private readonly JournalEntryService $journalService,
    ) {}

    // ─── Booking Revenue ────────────────────────────────────────

    /**
     * Record revenue when a booking is confirmed.
     *
     * DR 1030 Accounts Receivable - Guests
     * CR 4010 Room Revenue
     *
     * @param  Booking  $booking  (amounts already in BIGINT cents)
     */
    public function createBookingEntry(Booking $booking): JournalEntry
    {
        // Idempotency: prevent duplicate entries
        $existing = JournalEntry::where('reference_type', 'booking')
            ->where('reference_id', $booking->id)
            ->where('type', 'booking')
            ->first();

        if ($existing) {
            Log::info("Booking entry already exists for #{$booking->booking_number}");
            return $existing;
        }

        $arAccount = $this->resolveAccount($booking->hotel_id, '1030');
        $revenueAccount = $this->resolveAccount($booking->hotel_id, '4010');

        $dto = new CreateJournalEntryDTO(
            hotelId: $booking->hotel_id,
            branchId: $booking->branch_id ?? 0,
            date: now()->format('Y-m-d'),
            description: "Revenue recognized for booking #{$booking->booking_number}",
            type: 'booking',
            referenceType: 'booking',
            referenceId: $booking->id,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit(
                    $arAccount->id,
                    (int) $booking->total_amount,
                    "A/R - Booking #{$booking->booking_number}",
                ),
                LedgerLineDTO::credit(
                    $revenueAccount->id,
                    (int) $booking->total_amount,
                    "Room Revenue - Booking #{$booking->booking_number}",
                ),
            ],
        );

        return $this->journalService->create($dto);
    }

    // ─── Payment Received ───────────────────────────────────────

    /**
     * Record cash/bank receipt for a booking payment.
     *
     * DR 1010 Cash / 1020 Bank Account
     * CR 1030 Accounts Receivable - Guests
     *
     * @param  Booking  $booking
     * @param  int      $amountInCents  Amount received (may be partial)
     * @param  string   $method         cash|card|bank_transfer
     */
    public function recordPayment(Booking $booking, int $amountInCents, string $method = 'card'): JournalEntry
    {
        $cashCode = match ($method) {
            'cash' => '1010',
            default => '1020',
        };

        $cashAccount = $this->resolveAccount($booking->hotel_id, $cashCode);
        $arAccount = $this->resolveAccount($booking->hotel_id, '1030');

        $dto = new CreateJournalEntryDTO(
            hotelId: $booking->hotel_id,
            branchId: $booking->branch_id ?? 0,
            date: now()->format('Y-m-d'),
            description: "Payment received ({$method}) for booking #{$booking->booking_number}",
            type: 'standard',
            referenceType: 'booking',
            referenceId: $booking->id,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit(
                    $cashAccount->id,
                    $amountInCents,
                    "Cash/Bank - Payment for #{$booking->booking_number}",
                ),
                LedgerLineDTO::credit(
                    $arAccount->id,
                    $amountInCents,
                    "Clear A/R - Payment for #{$booking->booking_number}",
                ),
            ],
        );

        return $this->journalService->create($dto);
    }

    // ─── Expense Recording ──────────────────────────────────────

    /**
     * Record an operational expense.
     *
     * DR 5xxx Expense Account
     * CR 1020 Bank Account / 1010 Cash
     *
     * @param  Expense  $expense  (amount already in BIGINT cents)
     */
    public function recordExpense(Expense $expense): JournalEntry
    {
        $expenseCode = match ($expense->category) {
            'Salaries & Wages'       => '5010',
            'F&B Cost of Sales'      => '5020',
            'Linen & Laundry'        => '5030',
            'Maintenance & Repairs'  => '5040',
            'Utilities'              => '5050',
            'Marketing'              => '5060',
            default                  => '5010',
        };

        $expAccount = $this->resolveAccount($expense->hotel_id, $expenseCode);
        $sourceAccount = $expense->account_id
            ? Account::findOrFail($expense->account_id)
            : $this->resolveAccount($expense->hotel_id, '1020');

        $dto = new CreateJournalEntryDTO(
            hotelId: $expense->hotel_id,
            branchId: $expense->branch_id ?? 0,
            date: $expense->expense_date ?? now()->format('Y-m-d'),
            description: "Expense: {$expense->description}",
            type: 'standard',
            referenceType: 'expense',
            referenceId: $expense->id,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit(
                    $expAccount->id,
                    (int) $expense->amount,
                    $expense->description,
                ),
                LedgerLineDTO::credit(
                    $sourceAccount->id,
                    (int) $expense->amount,
                    "Payment for: {$expense->description}",
                ),
            ],
        );

        return $this->journalService->create($dto);
    }

    // ─── Payroll (Rule 5) ───────────────────────────────────────

    /**
     * Post payroll journal entries.
     *
     * Rule 5: payroll_records.journal_entry_id must be set before marking as paid.
     *
     * DR 5010 Salaries & Wages
     * CR 2020 Salaries Payable
     *
     * @param  PayrollRecord  $payroll  (amounts in BIGINT cents)
     */
    public function postPayrollEntry(PayrollRecord $payroll): JournalEntry
    {
        $salaryExpense = $this->resolveAccount($payroll->hotel_id, '5010');
        $salaryPayable = $this->resolveAccount($payroll->hotel_id, '2020');

        $dto = new CreateJournalEntryDTO(
            hotelId: $payroll->hotel_id,
            branchId: $payroll->branch_id ?? 0,
            date: now()->format('Y-m-d'),
            description: "Payroll: Employee #{$payroll->employee_profile_id} - Period #{$payroll->payroll_period_id}",
            type: 'payroll',
            referenceType: 'payroll_record',
            referenceId: $payroll->id,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit(
                    $salaryExpense->id,
                    (int) $payroll->net_salary,
                    "Salary Expense",
                ),
                LedgerLineDTO::credit(
                    $salaryPayable->id,
                    (int) $payroll->net_salary,
                    "Salary Payable",
                ),
            ],
        );

        $journal = $this->journalService->create($dto);

        // Rule 5: Link journal entry to payroll record
        $payroll->update(['journal_entry_id' => $journal->id]);

        return $journal;
    }

    // ─── Night Audit Room Charges ───────────────────────────────

    /**
     * Post nightly room revenue for all in-house guests.
     *
     * DR 1030 Accounts Receivable
     * CR 4010 Room Revenue
     *
     * @param  int     $hotelId
     * @param  int     $branchId
     * @param  string  $date
     * @param  int     $totalRevenueInCents  Aggregated room revenue for the night
     */
    public function postNightlyRoomCharges(int $hotelId, int $branchId, string $date, int $totalRevenueInCents): JournalEntry
    {
        $arAccount = $this->resolveAccount($hotelId, '1030');
        $revenueAccount = $this->resolveAccount($hotelId, '4010');

        $dto = new CreateJournalEntryDTO(
            hotelId: $hotelId,
            branchId: $branchId,
            date: $date,
            description: "Night Audit: Room charges for {$date}",
            type: 'night_audit',
            referenceType: 'night_audit',
            referenceId: null,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit(
                    $arAccount->id,
                    $totalRevenueInCents,
                    "Nightly A/R - {$date}",
                ),
                LedgerLineDTO::credit(
                    $revenueAccount->id,
                    $totalRevenueInCents,
                    "Nightly Room Revenue - {$date}",
                ),
            ],
        );

        return $this->journalService->create($dto);
    }

    // ─── F&B Sales ──────────────────────────────────────────────

    /**
     * Post F&B revenue from a restaurant order.
     *
     * DR 1030 Accounts Receivable (or Cash if direct payment)
     * CR 4020 F&B Revenue
     */
    public function postFnbSalesEntry(int $hotelId, int $branchId, int $amountInCents, string $orderNumber, string $paymentMethod = 'room_charge'): JournalEntry
    {
        $debitCode = $paymentMethod === 'cash' ? '1010' : '1030';
        $debitAccount = $this->resolveAccount($hotelId, $debitCode);
        $fnbRevenue = $this->resolveAccount($hotelId, '4020');

        $dto = new CreateJournalEntryDTO(
            hotelId: $hotelId,
            branchId: $branchId,
            date: now()->format('Y-m-d'),
            description: "F&B Revenue: Order #{$orderNumber}",
            type: 'standard',
            referenceType: 'restaurant_order',
            referenceId: null,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit($debitAccount->id, $amountInCents, "F&B Sale #{$orderNumber}"),
                LedgerLineDTO::credit($fnbRevenue->id, $amountInCents, "F&B Revenue #{$orderNumber}"),
            ],
        );

        return $this->journalService->create($dto);
    }

    // ─── Purchase Order Receipt ─────────────────────────────────

    /**
     * Post purchase order receipt to accounting.
     *
     * DR 1100/1110 Inventory Asset
     * CR 2010 Accounts Payable - Suppliers
     */
    public function postPurchaseEntry(int $hotelId, int $branchId, int $amountInCents, string $poNumber, string $category = 'fnb'): JournalEntry
    {
        $inventoryCode = match ($category) {
            'fnb'   => '1110',
            default => '1100',
        };
        $inventoryAccount = $this->resolveAccount($hotelId, $inventoryCode);
        $apAccount = $this->resolveAccount($hotelId, '2010');

        $dto = new CreateJournalEntryDTO(
            hotelId: $hotelId,
            branchId: $branchId,
            date: now()->format('Y-m-d'),
            description: "Purchase Order #{$poNumber} received",
            type: 'standard',
            referenceType: 'purchase_order',
            referenceId: null,
            createdBy: auth()->id(),
            lines: [
                LedgerLineDTO::debit($inventoryAccount->id, $amountInCents, "Inventory - PO #{$poNumber}"),
                LedgerLineDTO::credit($apAccount->id, $amountInCents, "A/P - PO #{$poNumber}"),
            ],
        );

        return $this->journalService->create($dto);
    }

    // ─── Internal Helpers ───────────────────────────────────────

    /**
     * Resolve an account by hotel_id + code.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    private function resolveAccount(int $hotelId, string $code): Account
    {
        return Account::withoutGlobalScopes()
            ->where('hotel_id', $hotelId)
            ->where('code', $code)
            ->firstOrFail();
    }
}
