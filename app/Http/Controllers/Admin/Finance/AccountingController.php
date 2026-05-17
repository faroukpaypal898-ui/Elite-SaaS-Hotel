<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\LedgerEntry;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PnLExport;
use App\Exports\BalanceSheetExport;

class AccountingController extends Controller
{
    /**
     * Display the Chart of Accounts.
     */
    public function chartOfAccounts()
    {
        $accounts = Account::orderBy('code')->get();
        
        // Calculate balances (simplified for demonstration)
        // In a real system, you'd join with LedgerEntry
        $accounts->each(function($account) {
            $debits = $account->ledgerEntries()->where('direction', 'debit')->sum('amount');
            $credits = $account->ledgerEntries()->where('direction', 'credit')->sum('amount');
            
            // Asset/Expense: Debit - Credit
            // Liability/Equity/Income: Credit - Debit
            if (in_array($account->type, ['asset', 'expense'])) {
                $account->balance = ($debits - $credits) / 100;
            } else {
                $account->balance = ($credits - $debits) / 100;
            }
        });

        return view('admin.finance.chart-of-accounts', compact('accounts'));
    }

    /**
     * Display the General Journal.
     */
    public function journal()
    {
        $entries = JournalEntry::with(['ledgerEntries.account', 'creator'])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.finance.journal', compact('entries'));
    }

    /**
     * Display a specific General Ledger.
     */
    public function ledger(Account $account)
    {
        $entries = LedgerEntry::where('account_id', $account->id)
            ->with('journalEntry')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.finance.ledger', compact('account', 'entries'));
    }
    /**
     * Store a new account.
     */
    public function storeAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10',
            'type' => 'required|in:asset,liability,equity,income,expense',
            'description' => 'nullable|string',
        ]);

        $validated['hotel_id'] = auth()->user()->hotel_id;
        $validated['is_active'] = true;

        Account::create($validated);

        return back()->with('success', 'Account created successfully.');
    }

    /**
     * Show the form to create a manual journal entry.
     */
    public function createJournal()
    {
        $accounts = Account::orderBy('code')->get();
        return view('admin.finance.create-journal', compact('accounts'));
    }

    /**
     * Store a manual journal entry.
     */
    public function storeJournal(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'entries' => 'required|array|min:2',
            'entries.*.account_id' => 'required|exists:accounts,id',
            'entries.*.direction' => 'required|in:debit,credit',
            'entries.*.amount' => 'required|numeric|min:0.01',
        ]);

        // Check if balanced
        $totalDebits = 0;
        $totalCredits = 0;

        foreach ($request->entries as $entry) {
            if ($entry['direction'] === 'debit') {
                $totalDebits += $entry['amount'];
            } else {
                $totalCredits += $entry['amount'];
            }
        }

        if (round($totalDebits, 2) !== round($totalCredits, 2)) {
            return back()->withErrors(['entries' => 'The journal entry is not balanced. Total Debits must equal Total Credits.'])->withInput();
        }

        \DB::transaction(function () use ($request) {
            $journal = JournalEntry::create([
                'hotel_id' => auth()->user()->hotel_id,
                'date' => $request->date,
                'description' => $request->description,
                'reference_type' => 'Manual',
                'created_by' => auth()->id(),
            ]);

            foreach ($request->entries as $entry) {
                LedgerEntry::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $entry['account_id'],
                    'amount' => (int) round($entry['amount'] * 100),
                    'direction' => $entry['direction'],
                ]);
            }
        });

        return redirect()->route('admin.finance.journal')->with('success', 'Journal entry posted successfully.');
    }

    /**
     * Sync accounting with existing operations (bookings/expenses).
     */
    public function syncWithOperations(\App\Services\AccountingSyncService $syncService)
    {
        $syncService->syncAll();
        return redirect()->back()->with('success', 'Financial data synchronized with operational records successfully.');
    }
    /**
     * Display the Profit & Loss Statement.
     */
    public function profitAndLoss(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $data = $this->getPnLData($startDate, $endDate);

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('admin.finance.reports.pdf.pnl', compact('data', 'startDate', 'endDate'));
                return $pdf->download("pnl_report_{$startDate}_{$endDate}.pdf");
            }
            if ($request->export === 'excel') {
                return Excel::download(new PnLExport($data), "pnl_report_{$startDate}_{$endDate}.xlsx");
            }
        }

        return view('admin.finance.reports.pnl', compact('data', 'startDate', 'endDate'));
    }

    private function getPnLData($startDate, $endDate)
    {
        $incomeAccounts = Account::where('type', 'income')->get();
        $expenseAccounts = Account::where('type', 'expense')->get();

        return [
            'income' => $incomeAccounts->map(function($acc) use ($startDate, $endDate) {
                return [
                    'name' => $acc->name,
                    'amount' => $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'credit')->sum('amount') / 100 - 
                                $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'debit')->sum('amount') / 100
                ];
            }),
            'expenses' => $expenseAccounts->map(function($acc) use ($startDate, $endDate) {
                return [
                    'name' => $acc->name,
                    'amount' => $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'debit')->sum('amount') / 100 - 
                                $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'credit')->sum('amount') / 100
                ];
            }),
        ];
    }

    /**
     * Display the Balance Sheet.
     */
    public function balanceSheet(Request $request)
    {
        $data = $this->getBalanceSheetData();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('admin.finance.reports.pdf.balance-sheet', compact('data'));
                return $pdf->download("balance_sheet_" . now()->format('Y-m-d') . ".pdf");
            }
            if ($request->export === 'excel') {
                return Excel::download(new BalanceSheetExport($data), "balance_sheet_" . now()->format('Y-m-d') . ".xlsx");
            }
        }

        return view('admin.finance.reports.balance-sheet', compact('data'));
    }

    private function getBalanceSheetData()
    {
        $assetAccounts = Account::where('type', 'asset')->get();
        $liabilityAccounts = Account::where('type', 'liability')->get();
        $equityAccounts = Account::where('type', 'equity')->get();

        $calculateBalance = function($acc) {
            $debits = $acc->ledgerEntries()->where('direction', 'debit')->sum('amount');
            $credits = $acc->ledgerEntries()->where('direction', 'credit')->sum('amount');
            return in_array($acc->type, ['asset', 'expense']) ? ($debits - $credits) / 100 : ($credits - $debits) / 100;
        };

        return [
            'assets' => $assetAccounts->map(fn($acc) => ['name' => $acc->name, 'balance' => $calculateBalance($acc)]),
            'liabilities' => $liabilityAccounts->map(fn($acc) => ['name' => $acc->name, 'balance' => $calculateBalance($acc)]),
            'equity' => $equityAccounts->map(fn($acc) => ['name' => $acc->name, 'balance' => $calculateBalance($acc)]),
        ];
    }

    /**
     * Display the A/R Aging Report.
     */
    public function arAging()
    {
        $arAccount = \App\Models\Account::where('code', '1200')->first();
        if (!$arAccount) {
            return view('admin.finance.reports.ar-aging', ['aging' => []]);
        }

        // Get all ledger entries for A/R grouped by booking reference
        $entries = \App\Models\LedgerEntry::where('account_id', $arAccount->id)
            ->with(['journalEntry' => function($q) {
                $q->where('reference_type', 'Booking');
            }])
            ->get();

        $balancesPerBooking = [];
        foreach ($entries as $entry) {
            if (!$entry->journalEntry || !$entry->journalEntry->reference_id) continue;
            
            $bookingId = $entry->journalEntry->reference_id;
            if (!isset($balancesPerBooking[$bookingId])) {
                $balancesPerBooking[$bookingId] = 0;
            }
            
            if ($entry->direction === 'debit') {
                $balancesPerBooking[$bookingId] += $entry->amount;
            } else {
                $balancesPerBooking[$bookingId] -= $entry->amount;
            }
        }

        $aging = [
            'current' => collect(),
            '30_60'   => collect(),
            '60_90'   => collect(),
            'over_90' => collect(),
        ];

        foreach ($balancesPerBooking as $bookingId => $balanceCents) {
            if ($balanceCents <= 0) continue;

            $booking = \App\Models\Booking::with('user')->find($bookingId);
            if (!$booking) continue;

            $daysPastDue = now()->diffInDays($booking->check_out, false);
            $daysPastDue = $daysPastDue < 0 ? abs($daysPastDue) : 0;

            $item = [
                'id' => $booking->id,
                'number' => $booking->booking_number,
                'guest' => $booking->user->name ?? 'Unknown',
                'amount' => $balanceCents / 100,
                'due_date' => $booking->check_out,
                'days' => $daysPastDue
            ];

            if ($daysPastDue <= 30) {
                $aging['current']->push($item);
            } elseif ($daysPastDue <= 60) {
                $aging['30_60']->push($item);
            } elseif ($daysPastDue <= 90) {
                $aging['60_90']->push($item);
            } else {
                $aging['over_90']->push($item);
            }
        }

        return view('admin.finance.reports.ar-aging', compact('aging'));
    }

    /**
     * Send a payment reminder to the guest.
     */
    public function sendReminder(\App\Models\Booking $booking, Request $request)
    {
        $arAccount = Account::where('code', '1200')->first();
        if (!$arAccount) {
            return back()->with('error', 'A/R account not found.');
        }

        // Calculate current balance for this booking
        $debits = LedgerEntry::where('account_id', $arAccount->id)
            ->whereHas('journalEntry', fn($q) => $q->where('reference_type', 'Booking')->where('reference_id', $booking->id))
            ->where('direction', 'debit')
            ->sum('amount');
        
        $credits = LedgerEntry::where('account_id', $arAccount->id)
            ->whereHas('journalEntry', fn($q) => $q->where('reference_type', 'Booking')->where('reference_id', $booking->id))
            ->where('direction', 'credit')
            ->sum('amount');

        $balance = ($debits - $credits) / 100;

        if ($balance <= 0) {
            return back()->with('info', 'This booking has no outstanding balance.');
        }

        if (!$booking->user) {
            return back()->with('error', 'No guest associated with this booking.');
        }

        // Send Notification
        $booking->user->notify(new \App\Notifications\PaymentReminderNotification($booking, $balance));

        return back()->with('success', 'Payment reminder sent to ' . $booking->user->name);
    }
}
