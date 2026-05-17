@extends('layouts.admin')

@section('title', 'General Ledger: ' . $account->name)

@section('content')
<div class="p-6">
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.finance.chart-of-accounts') }}" class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-indigo-500 transition">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <div class="flex items-center gap-2">
                <span class="font-mono text-indigo-500 font-bold tracking-widest">{{ $account->code }}</span>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $account->name }}</h1>
            </div>
            <div class="flex items-center gap-3 mt-1">
                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-widest bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-600">
                    Type: {{ $account->type }}
                </span>
                <span class="text-xs text-slate-500 dark:text-slate-400">
                    <i class="fa-solid fa-calculator mr-1"></i>
                    @if(in_array($account->type, ['asset', 'expense']))
                        <span class="text-indigo-500 font-bold">Debits - Credits</span> (Normal Debit)
                    @else
                        <span class="text-indigo-500 font-bold">Credits - Debits</span> (Normal Credit)
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.ledger_balance') }}</div>
            <div class="text-3xl font-black text-indigo-600">
                @php
                    $debits = $account->ledgerEntries()->sum('debit_amount');
                    $credits = $account->ledgerEntries()->sum('credit_amount');
                    $balance = in_array($account->type, ['asset', 'expense']) ? ($debits - $credits) : ($credits - $debits);
                @endphp
                {{ branch_or_hotel('currency', 'USD') }} {{ number_format($balance / 100, 2) }}
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.debit') }} (Total)</div>
            <div class="text-2xl font-bold text-slate-800 dark:text-white">
                {{ branch_or_hotel('currency', 'USD') }} {{ number_format($debits / 100, 2) }}
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="text-xs font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('finance.credit') }} (Total)</div>
            <div class="text-2xl font-bold text-slate-800 dark:text-white">
                {{ branch_or_hotel('currency', 'USD') }} {{ number_format($credits / 100, 2) }}
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('finance.expense_date') }}</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Journal Ref') }}</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('finance.expense_description') }}</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">{{ __('finance.debit') }}</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">{{ __('finance.credit') }}</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">{{ __('finance.ledger_balance') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @php $runningBalance = 0; @endphp
                @foreach($entries->reverse() as $entry)
                    @php
                        if ($account->type === 'asset' || $account->type === 'expense') {
                            $runningBalance += ($entry->debit_amount - $entry->credit_amount);
                        } else {
                            $runningBalance += ($entry->credit_amount - $entry->debit_amount);
                        }
                    @endphp
                @endforeach
                
                @foreach($entries as $entry)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                    <td class="p-4 text-sm text-slate-600 dark:text-slate-400">
                        {{ $entry->journalEntry->date->format('Y-m-d') }}
                    </td>
                    <td class="p-4">
                        <span class="text-xs font-bold text-indigo-500">
                            #{{ $entry->journalEntry->entry_number ?? 'JE-' . str_pad($entry->journal_entry_id, 6, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>
                    <td class="p-4 text-sm font-bold text-slate-700 dark:text-slate-300">
                        {{ $entry->journalEntry->description }}
                    </td>
                    <td class="p-4 text-right font-mono text-sm">
                        @if($entry->debit_amount > 0)
                            <span class="text-emerald-600 font-bold">{{ number_format($entry->debit_amount / 100, 2) }}</span>
                        @else
                            <span class="text-slate-300 dark:text-slate-600">-</span>
                        @endif
                    </td>
                    <td class="p-4 text-right font-mono text-sm">
                        @if($entry->credit_amount > 0)
                            <span class="text-rose-600 font-bold">{{ number_format($entry->credit_amount / 100, 2) }}</span>
                        @else
                            <span class="text-slate-300 dark:text-slate-600">-</span>
                        @endif
                    </td>
                    <td class="p-4 text-right font-mono font-bold text-slate-800 dark:text-white">
                        {{ number_format($runningBalance / 100, 2) }}
                        @php
                            if ($account->type === 'asset' || $account->type === 'expense') {
                                $runningBalance -= ($entry->debit_amount - $entry->credit_amount);
                            } else {
                                $runningBalance -= ($entry->credit_amount - $entry->debit_amount);
                            }
                        @endphp
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $entries->links() }}
    </div>
</div>
@endsection
