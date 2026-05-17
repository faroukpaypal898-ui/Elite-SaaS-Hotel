@extends('layouts.admin')

@section('title', __('finance.expense_management'))
@section('page_title', __('finance.business_expenses'))

@section('content')
<div class="space-y-6">

    {{-- Alerts --}}
    @if(session('success'))
    <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 px-5 py-4 rounded-2xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($totals as $total)
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ $total->currency_code }}</p>
            <p class="text-xl font-black text-rose-600 dark:text-rose-400">
                -{{ number_format($total->total, 2) }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Total Spent</p>
        </div>
        @endforeach
        @if($totals->isEmpty())
        <div class="col-span-4 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 p-6 text-center text-slate-400 text-sm">
            No expense totals yet.
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- ── Record New Expense Form ── --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                <h3 class="text-base font-black text-slate-800 dark:text-white mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-indigo-500"></i>
                    {{ __('finance.record_new_expense') }}
                </h3>
                <form action="{{ route('admin.finance.expenses.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('finance.expense_category') }}</label>
                            <select name="category" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('finance.expense_amount') }}</label>
                                <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required
                                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white" placeholder="0.00">
                                @error('amount')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('common.currency') }}</label>
                                <select name="currency_code" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white">
                                    @foreach($currencies as $currency)
                                        <option value="{{ $currency->code }}" {{ old('currency_code', 'USD') == $currency->code ? 'selected' : '' }}>
                                            {{ $currency->code }} ({{ $currency->symbol }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('finance.expense_date') }}</label>
                            <input type="date" name="expense_date" value="{{ old('expense_date', date('Y-m-d')) }}" required
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('finance.expense_description') }}</label>
                            <textarea name="description" rows="3"
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white"
                                placeholder="{{ __('finance.expense_desc_hint') }}">{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none flex items-center justify-center gap-2 text-sm uppercase tracking-widest">
                            <i class="fas fa-plus"></i> {{ __('finance.record_expense') }}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Filter Panel --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                <h3 class="text-base font-black text-slate-800 dark:text-white mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-filter text-indigo-400"></i> Filter Expenses
                </h3>
                <form method="GET" action="{{ route('admin.finance.expenses.index') }}" class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Category</label>
                        <select name="category" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">From</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">To</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition dark:text-white">
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-slate-800 dark:bg-slate-700 hover:bg-indigo-600 text-white font-black py-2.5 rounded-xl text-xs uppercase tracking-widest transition">
                            Apply Filter
                        </button>
                        <a href="{{ route('admin.finance.expenses.index') }}" class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-slate-800 rounded-xl text-xs font-bold transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Expense Table ── --}}
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex flex-col md:flex-row justify-between items-center gap-4">
                    <h3 class="text-base font-black text-slate-800 dark:text-white">{{ __('finance.recent_transactions') }}</h3>
                    @include('partials.search-bar', ['placeholder' => __('finance.search_expenses')])
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Date / Category</th>
                                <th class="px-6 py-4">Description</th>
                                <th class="px-6 py-4 text-right">Amount</th>
                                <th class="px-6 py-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                            @forelse($expenses as $expense)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $expense->expense_date->format('d M, Y') }}</div>
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider
                                        @switch($expense->category)
                                            @case('Salary')      bg-blue-50 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400 @break
                                            @case('Utilities')   bg-amber-50 text-amber-600 dark:bg-amber-900/20 dark:text-amber-400 @break
                                            @case('Maintenance') bg-orange-50 text-orange-600 dark:bg-orange-900/20 dark:text-orange-400 @break
                                            @case('Marketing')   bg-purple-50 text-purple-600 dark:bg-purple-900/20 dark:text-purple-400 @break
                                            @case('Supplies')    bg-teal-50 text-teal-600 dark:bg-teal-900/20 dark:text-teal-400 @break
                                            @default             bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-400
                                        @endswitch
                                    ">{{ $expense->category }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-slate-600 dark:text-slate-400 max-w-[200px] truncate">{{ $expense->description ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 px-3 py-1 rounded-lg text-sm font-black">
                                        @php $sym = $currencies->firstWhere('code', $expense->currency_code)?->symbol ?? $expense->currency_code; @endphp
                                        -{{ $sym }} {{ number_format($expense->amount, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.finance.expenses.edit', $expense) }}"
                                           class="w-8 h-8 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 flex items-center justify-center transition">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                        </a>
                                        <form action="{{ route('admin.finance.expenses.destroy', $expense) }}" method="POST"
                                              onsubmit="return confirm('Delete this expense?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20 flex items-center justify-center transition">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <i class="fa-solid fa-receipt text-slate-200 dark:text-slate-700 text-5xl mb-4 block"></i>
                                    <p class="text-slate-400 font-medium">{{ __('finance.no_expenses_recorded') }}</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($expenses->hasPages())
                <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
                    {{ $expenses->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
