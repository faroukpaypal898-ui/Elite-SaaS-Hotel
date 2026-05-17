@extends('layouts.admin')

@section('title', __('nav.general_journal'))

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('nav.general_journal') }}</h1>
            <p class="text-slate-500 dark:text-slate-400">{{ __('finance.accounting_center_desc') }}</p>
        </div>
        <div class="flex gap-2">
            <button class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-4 py-2 rounded-lg font-bold border border-slate-200 dark:border-slate-700 transition">
                <i class="fa-solid fa-filter mr-2"></i> {{ __('finance.filter') }}
            </button>
            <a href="{{ route('admin.finance.journal.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-bold transition">
                <i class="fa-solid fa-plus mr-2"></i> {{ __('finance.record_new_expense') }}
            </a>
        </div>
    </div>

    <div class="space-y-4">
        @foreach($entries as $entry)
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
            <div class="bg-slate-50 dark:bg-slate-900/50 p-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <span class="text-sm font-black text-indigo-500">
                        #{{ $entry->entry_number ?? 'JE-' . str_pad($entry->id, 6, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="text-sm font-bold text-slate-600 dark:text-slate-400">
                        <i class="fa-solid fa-calendar-day mr-1 text-slate-400"></i> {{ $entry->date->format('M d, Y') }}
                    </span>
                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-tighter bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-400">
                        {{ $entry->type ?? $entry->reference_type }}
                    </span>
                    @if($entry->status === 'posted')
                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-tighter bg-emerald-100 text-emerald-600 border border-emerald-200">
                            {{ __('Posted') }}
                        </span>
                    @endif
                </div>
                <div class="text-xs text-slate-400">
                    {{ __('finance.recorded_by', ['name' => $entry->creator->name ?? 'System', 'time' => $entry->created_at->format('H:i')]) }}
                </div>
            </div>
            
            <div class="p-0">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 dark:border-slate-700/50">
                            <th class="px-6 py-2">{{ __('finance.account') }}</th>
                            <th class="px-6 py-2 text-right">{{ __('finance.debit') }}</th>
                            <th class="px-6 py-2 text-right">{{ __('finance.credit') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                        @foreach($entry->ledgerEntries as $ledger)
                        <tr>
                            <td class="px-6 py-3">
                                <a href="{{ route('admin.finance.ledger', $ledger->account) }}" class="flex items-center gap-2 group">
                                    <span class="font-mono text-xs text-slate-400 group-hover:text-indigo-500">{{ $ledger->account->code }}</span>
                                    <span class="font-bold text-slate-700 dark:text-slate-300 group-hover:text-indigo-500 transition {{ $ledger->credit_amount > 0 ? 'ml-6' : '' }}">
                                        {{ $ledger->account->name }}
                                    </span>
                                </a>
                            </td>
                            <td class="px-6 py-3 text-right font-mono text-sm">
                                @if($ledger->debit_amount > 0)
                                    <span class="text-slate-800 dark:text-white font-bold">{{ number_format($ledger->debit_amount / 100, 2) }}</span>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-right font-mono text-sm">
                                @if($ledger->credit_amount > 0)
                                    <span class="text-slate-800 dark:text-white font-bold">{{ number_format($ledger->credit_amount / 100, 2) }}</span>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-3 bg-slate-50/50 dark:bg-slate-900/20 text-xs italic text-slate-500">
                {{ __('finance.memo') ?? 'Memo' }}: {{ $entry->description }}
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $entries->links() }}
    </div>
</div>
@endsection
