<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Expense;
use App\Services\CurrencyService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class FinanceDashboardController extends Controller
{
    private $currencyService;

    public function __construct(CurrencyService $currencyService)
    {
        $this->currencyService = $currencyService;
    }

    public function index()
    {
        $data = $this->getDashboardData();
        return view('admin.finance.dashboard', $data);
    }

    private function getDashboardData()
    {
        $hotel = app('tenant');
        $hotelId = $hotel->id;
        $baseCurrency = $hotel->currency ?? 'USD';
        $branch = current_branch();

        // 1. Get Accounting-based Revenue & Expenses (MTD)
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        $incomeAccounts = \App\Models\Account::where('type', 'income')->get();
        $expenseAccounts = \App\Models\Account::where('type', 'expense')->get();

        $totalRevenue = $incomeAccounts->sum(function($acc) use ($startDate, $endDate) {
            return $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'credit')->sum('amount') / 100 - 
                   $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'debit')->sum('amount') / 100;
        });

        $totalExpenses = $expenseAccounts->sum(function($acc) use ($startDate, $endDate) {
            return $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'debit')->sum('amount') / 100 - 
                   $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$startDate, $endDate]))->where('direction', 'credit')->sum('amount') / 100;
        });

        $profit = $totalRevenue - $totalExpenses;
        $profitMargin = $totalRevenue > 0 ? ($profit / $totalRevenue) * 100 : 0;

        // Recently Added Expenses (Operational for visibility)
        $recentExpenseQuery = Expense::latest();
        if ($branch) {
            $recentExpenseQuery->where('branch_id', $branch->id);
        }
        $recentExpenses = $recentExpenseQuery->take(5)->get();

        // Chart Data (Last 6 months) - Also aligning with accounting if possible, but keep operational for performance
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $monthlyRev = $incomeAccounts->sum(function($acc) use ($start, $end) {
                return $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$start, $end]))->where('direction', 'credit')->sum('amount') / 100;
            });

            $monthlyExp = $expenseAccounts->sum(function($acc) use ($start, $end) {
                return $acc->ledgerEntries()->whereHas('journalEntry', fn($q) => $q->whereBetween('date', [$start, $end]))->where('direction', 'debit')->sum('amount') / 100;
            });

            $chartData[] = [
                'label' => $month->format('M'),
                'revenue' => $monthlyRev,
                'expenses' => $monthlyExp,
            ];
        }

        $branches = \App\Models\Branch::where('hotel_id', $hotelId)->get();

        // Advanced Accounting KPIs
        $kpiService = app(\App\Services\Analytics\KpiService::class);
        $accountingKpis = [
            'dso' => $kpiService->dso($hotel),
            'current_ratio' => $kpiService->currentRatio($hotel),
            'gop' => $kpiService->gop($hotel, $startDate, $endDate),
        ];

        // Accountant Specific Data
        $bankAccount = \App\Models\Account::where('code', '1010')->first();
        $cashAccount = \App\Models\Account::where('code', '1000')->first();
        $arAccount = \App\Models\Account::where('code', '1200')->first();

        $calculateBalance = function($acc) {
            if (!$acc) return 0;
            $debits = $acc->ledgerEntries()->where('direction', 'debit')->sum('amount');
            $credits = $acc->ledgerEntries()->where('direction', 'credit')->sum('amount');
            return in_array($acc->type, ['asset', 'expense']) ? ($debits - $credits) / 100 : ($credits - $debits) / 100;
        };

        $accountantData = [
            'bank_balance' => $calculateBalance($bankAccount),
            'cash_balance' => $calculateBalance($cashAccount),
            'ar_balance' => $calculateBalance($arAccount),
            'recent_journals' => \App\Models\JournalEntry::with('creator')->latest()->take(5)->get(),
            'pending_audit' => \App\Models\JournalEntry::where('date', '>', now())->count(),
        ];

        return compact('totalRevenue', 'totalExpenses', 'profit', 'profitMargin', 'baseCurrency', 'recentExpenses', 'branch', 'chartData', 'branches', 'accountingKpis', 'accountantData');
    }

    public function runIntegrityCheck()
    {
        $totalDebits = \App\Models\LedgerEntry::where('direction', 'debit')->sum('amount');
        $totalCredits = \App\Models\LedgerEntry::where('direction', 'credit')->sum('amount');

        $isBalanced = $totalDebits === $totalCredits;
        $diff = abs($totalDebits - $totalCredits) / 100;

        return response()->json([
            'status' => $isBalanced ? 'success' : 'error',
            'message' => $isBalanced ? 'All ledgers are perfectly balanced (Debits = Credits).' : "Imbalance detected! Difference: {$diff}",
            'total_debits' => $totalDebits / 100,
            'total_credits' => $totalCredits / 100,
        ]);
    }

    public function exportPdf()
    {
        $data = $this->getDashboardData();
        $pdf = Pdf::loadView('admin.finance.reports.pdf.dashboard', $data);
        return $pdf->download('finance_executive_summary.pdf');
    }

    public function exportExcel()
    {
        $data = $this->getDashboardData();
        return Excel::download(new \App\Exports\FinanceDashboardExport($data), 'finance_summary.xlsx');
    }
}
