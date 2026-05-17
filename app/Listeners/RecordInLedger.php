<?php

namespace App\Listeners;

use App\Events\HR\PayrollApproved;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\LedgerEntry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class RecordInLedger
{
    /**
     * Handle the event.
     */
    public function handle(PayrollApproved $event): void
    {
        $payroll = $event->payroll;

        DB::transaction(function () use ($payroll) {
            // 1. Get or create accounts
            $expenseAccount = Account::firstOrCreate(
                ['hotel_id' => $payroll->hotel_id, 'code' => '5001'],
                [
                    'name' => 'Salaries & Wages Expense',
                    'type' => 'expense',
                    'is_active' => true
                ]
            );

            $payableAccount = Account::firstOrCreate(
                ['hotel_id' => $payroll->hotel_id, 'code' => '2001'],
                [
                    'name' => 'Salaries Payable',
                    'type' => 'liability',
                    'is_active' => true
                ]
            );

            // 2. Create Journal Entry
            $journal = JournalEntry::create([
                'hotel_id' => $payroll->hotel_id,
                'date' => now(),
                'description' => "Payroll Approval - {$payroll->employee->user->name} - Period {$payroll->period_month}/{$payroll->period_year}",
                'reference_type' => 'payroll',
                'reference_id' => $payroll->id,
                'created_by' => auth()->id() ?? $payroll->approved_by,
            ]);

            // 3. Create Ledger Entries (Debit Expense, Credit Payable)
            LedgerEntry::create([
                'journal_entry_id' => $journal->id,
                'account_id' => $expenseAccount->id,
                'amount' => $payroll->net_salary,
                'direction' => 'debit',
            ]);

            LedgerEntry::create([
                'journal_entry_id' => $journal->id,
                'account_id' => $payableAccount->id,
                'amount' => $payroll->net_salary,
                'direction' => 'credit',
            ]);
        });
    }
}
