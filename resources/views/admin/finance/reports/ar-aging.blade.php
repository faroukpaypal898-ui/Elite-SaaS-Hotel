@extends('layouts.admin')

@section('title', 'A/R Aging Report')

@push('styles')
<style>
    @media print {
        aside, header, nav, .sidebar, .top-bar, .no-print, button, .flex.gap-3 {
            display: none !important;
        }
        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .p-6 {
            padding: 0 !important;
        }
        .grid {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        .md\:grid-cols-4 > div {
            width: 23% !important;
            border: 1px solid #ccc !important;
            padding: 10px !important;
        }
        .bg-white, .dark\:bg-slate-800 {
            background: white !important;
            color: black !important;
            box-shadow: none !important;
            border: 1px solid #eee !important;
        }
        h1, h3, p, td, th {
            color: black !important;
        }
    }
</style>
@endpush

@section('content')
<div class="p-6">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-slate-800 dark:text-white">{{ __('finance.ar_aging_report') }}</h1>
            <p class="text-slate-500 font-medium">{{ __('finance.aging_analysis') }}</p>
        </div>
        <div class="flex gap-3 no-print">
            <button onclick="window.print()" class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 transition flex items-center gap-2">
                <i class="fa-solid fa-print"></i> {{ __('finance.print_report') }}
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check"></i> {{ session('success
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
    </div>
    @endif') }}

    <!-- Aging Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border-l-4 border-emerald-500 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('finance.current_aging') }}</p>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($aging['current']->sum('amount'), 2) }}</h3>
            <p class="text-[10px] text-emerald-500 font-bold mt-1">{{ __('finance.invoices_count', ['count' => $aging['current']->count()]) }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border-l-4 border-amber-500 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('finance.past_due_30') }}</p>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($aging['30_60']->sum('amount'), 2) }}</h3>
            <p class="text-[10px] text-amber-500 font-bold mt-1">{{ __('finance.invoices_count', ['count' => $aging['30_60']->count()]) }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border-l-4 border-orange-500 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('finance.past_due_60') }}</p>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($aging['60_90']->sum('amount'), 2) }}</h3>
            <p class="text-[10px] text-orange-500 font-bold mt-1">{{ __('finance.invoices_count', ['count' => $aging['60_90']->count()]) }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border-l-4 border-rose-500 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('finance.past_due_90') }}</p>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($aging['over_90']->sum('amount'), 2) }}</h3>
            <p class="text-[10px] text-rose-500 font-bold mt-1">{{ __('finance.invoices_count', ['count' => $aging['over_90']->count()]) }}</p>
        </div>
    </div>

    <!-- Detailed List -->
    <div class="space-y-8">
        @foreach($aging as $bucket => $items)
            @if($items->count() > 0)
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="p-4 bg-slate-50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                    <h4 class="font-black text-slate-700 dark:text-slate-300 uppercase tracking-[0.2em] text-[10px]">
                        @if($bucket == 'current') {{ __('finance.current_aging @elseif($bucket == '30_60') {{ __('finance.past_due_30') }} @elseif($bucket == '60_90') {{ __('finance.past_due_60') }} @else {{ __('finance.past_due_90') }} @endif
                    </h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 dark:border-slate-700">
                                <th class="p-4">{{ __('finance.invoice_no') }}</th>
                                <th class="p-4">{{ __('finance.guest_company') }}</th>
                                <th class="p-4">{{ __('finance.due_date') }}</th>
                                <th class="p-4">{{ __('finance.days_past_due') }}</th>
                                <th class="p-4 text-right">{{ __('finance.balance_due') }}</th>
                                <th class="p-4 text-center">{{ __('finance.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @foreach($items as $item)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                                <td class="p-4 text-xs font-bold text-indigo-600">#{{ $item['number'] }}</td>
                                <td class="p-4 text-xs font-black text-slate-800 dark:text-white">{{ $item['guest'] }}</td>
                                <td class="p-4 text-xs font-medium text-slate-500">{{ $item['due_date']->format('M d, Y') }}</td>
                                <td class="p-4">
                                    <span class="text-xs font-black {{ $item['days'] > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                        {{ $item['days'] }} {{ __('finance.days') }}
                                    </span>
                                </td>
                                <td class="p-4 text-right text-xs font-black text-slate-800 dark:text-white">{{ number_format($item['amount'], 2) }}</td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('admin.finance.reports.ar-aging.reminder', $item['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition">
                                            {{ __('finance.send_reminder') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach') }}
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        @endforeach

        @if(collect($aging)->flatten(1)->count() == 0)
            <div class="bg-white dark:bg-slate-800 p-12 rounded-3xl text-center border-2 border-dashed border-slate-200 dark:border-slate-700">
                <i class="fa-solid fa-face-smile text-5xl text-emerald-500 mb-4"></i>
                <h3 class="text-xl font-black text-slate-800 dark:text-white">{{ __('finance.all_clear</h3>
                <p class="text-slate-500">{{ __('finance.no_ar_outstanding') }}</p>
            </div>
        @endif') }}
    </div>
</div>
@endsection
