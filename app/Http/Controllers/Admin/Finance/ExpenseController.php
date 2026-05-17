<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Currency;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::search($request->search)
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->date_from, fn($q) => $q->whereDate('expense_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('expense_date', '<=', $request->date_to))
            ->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        $currencies = Currency::where('is_active', true)->get();

        $totals = Expense::selectRaw('currency_code, SUM(amount) as total')
            ->groupBy('currency_code')
            ->get();

        $categories = ['Salary', 'Utilities', 'Maintenance', 'Marketing', 'Supplies', 'Other'];

        return view('admin.finance.expenses.index', compact('expenses', 'currencies', 'totals', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category'      => 'required|string',
            'amount'        => 'required|numeric|min:0.01',
            'currency_code' => 'required|string|exists:currencies,code',
            'expense_date'  => 'required|date',
            'description'   => 'nullable|string|max:1000',
        ]);

        Expense::create([
            ...$validated,
            'hotel_id'  => app('tenant')->id,
            'branch_id' => app('branch')?->id,
        ]);

        return redirect()->route('admin.finance.expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense)
    {
        $currencies = Currency::where('is_active', true)->get();
        $categories = ['Salary', 'Utilities', 'Maintenance', 'Marketing', 'Supplies', 'Other'];
        return view('admin.finance.expenses.edit', compact('expense', 'currencies', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'category'      => 'required|string',
            'amount'        => 'required|numeric|min:0.01',
            'currency_code' => 'required|string|exists:currencies,code',
            'expense_date'  => 'required|date',
            'description'   => 'nullable|string|max:1000',
        ]);

        $expense->update($validated);

        return redirect()->route('admin.finance.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.finance.expenses.index')->with('success', 'Expense deleted.');
    }
}
