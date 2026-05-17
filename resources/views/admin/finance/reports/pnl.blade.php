@extends('layouts.admin')

@section('title', __('finance.pnl_statement'))

@section('content')
<div class="p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 dark:text-white">{{ __('finance.pnl_statement') }}</h1>
            <p class="text-slate-500">{{ __('finance.accounting_center_desc') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <form action="{{ route('admin.finance.sync') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-black transition flex items-center gap-2">
                    <i class="fa-solid fa-rotate"></i> {{ __('nav.sync_data') }}
                </button>
            </form>
            <form action="{{ route('admin.finance.reports.pnl') }}" method="GET" class="flex gap-3 bg-white dark:bg-slate-800 p-2 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                <input type="date" name="start_date" value="{{ $startDate }}" class="bg-transparent border-none text-xs focus:ring-0 text-slate-600 dark:text-slate-300">
                <span class="text-slate-300 self-center">{{ __('to') }}</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="bg-transparent border-none text-xs focus:ring-0 text-slate-600 dark:text-slate-300">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-700 transition">{{ __('Update') }}</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            {{-- Income Section --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="bg-emerald-50 dark:bg-emerald-900/20 p-4 border-b border-emerald-100 dark:border-emerald-900/30 flex justify-between items-center">
                    <h3 class="font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-widest text-xs">{{ __('finance.income') }}</h3>
                    <span class="text-xl font-black text-emerald-600">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($data['income']->sum('amount'), 2) }}</span>
                </div>
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($data['income'] as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                            <td class="p-4 text-slate-700 dark:text-slate-300 font-bold">
                                {{ __('finance.' . Str::slug($item['name'], '_')) !== 'finance.' . Str::slug($item['name'], '_') ? __('finance.' . Str::slug($item['name'], '_')) : $item['name'] }}
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-slate-800 dark:text-white">{{ number_format($item['amount'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Expenses Section --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="bg-rose-50 dark:bg-rose-900/20 p-4 border-b border-rose-100 dark:border-rose-900/30 flex justify-between items-center">
                    <h3 class="font-black text-rose-700 dark:text-rose-400 uppercase tracking-widest text-xs">{{ __('finance.total_operating_expenses') }}</h3>
                    <span class="text-xl font-black text-rose-600">({{ branch_or_hotel('currency', 'USD') }} {{ number_format($data['expenses']->sum('amount'), 2) }})</span>
                </div>
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($data['expenses'] as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                            <td class="p-4 text-slate-700 dark:text-slate-300 font-bold">
                                {{ __('finance.' . Str::slug($item['name'], '_')) !== 'finance.' . Str::slug($item['name'], '_') ? __('finance.' . Str::slug($item['name'], '_')) : $item['name'] }}
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-slate-800 dark:text-white">{{ number_format($item['amount'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Net Income Section --}}
            @php
                $netIncome = $data['income']->sum('amount') - $data['expenses']->sum('amount');
            @endphp
            <div class="bg-slate-900 text-white p-6 rounded-2xl shadow-xl flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black uppercase tracking-widest opacity-50 text-xs mb-1">{{ __('finance.net_income_loss') }}</h2>
                    <p class="text-slate-400 text-xs">{{ __('finance.accrual_basis_desc') }}</p>
                </div>
                <div class="text-4xl font-black {{ $netIncome >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ branch_or_hotel('currency', 'USD') }} {{ number_format($netIncome, 2) }}
                </div>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Professional Summary Card --}}
            <div class="bg-indigo-600 text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="font-black uppercase tracking-widest text-xs mb-4 opacity-70">{{ __('finance.gop_margin') }}</h3>
                    <div class="text-3xl font-black mb-2">
                        @php
                            $revenue = $data['income']->sum('amount');
                            $margin = $revenue > 0 ? ($netIncome / $revenue) * 100 : 0;
                        @endphp
                        {{ number_format($margin, 1) }}%
                    </div>
                    <p class="text-indigo-200 text-xs leading-relaxed">{{ __('finance.efficiency_desc') }}</p>
                </div>
                <i class="fa-solid fa-chart-line absolute -right-4 -bottom-4 text-8xl opacity-10 rotate-12"></i>
            </div>

            <form action="{{ route('admin.finance.reports.pnl') }}" method="GET" class="flex gap-3 bg-white dark:bg-slate-800 p-2 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                <input type="date" name="start_date" value="{{ $startDate }}" class="bg-transparent border-none text-xs focus:ring-0 text-slate-600 dark:text-slate-300">
                <span class="text-slate-300 self-center">{{ __('finance.to') }}</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="bg-transparent border-none text-xs focus:ring-0 text-slate-600 dark:text-slate-300">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-700 transition">{{ __('finance.update') }}</button>
            </form>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <h3 class="font-black uppercase tracking-widest text-[10px] text-slate-400 mb-4">{{ __('finance.export_options') }}</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.finance.reports.pnl', ['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'pdf']) }}" class="bg-slate-100 dark:bg-slate-700 p-3 rounded-xl text-center hover:bg-slate-200 transition">
                        <i class="fa-solid fa-file-pdf block text-rose-500 mb-1"></i>
                        <span class="text-[10px] font-bold">{{ __('finance.pdf_report') }}</span>
                    </a>
                    <a href="{{ route('admin.finance.reports.pnl', ['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'excel']) }}" class="bg-slate-100 dark:bg-slate-700 p-3 rounded-xl text-center hover:bg-slate-200 transition">
                        <i class="fa-solid fa-file-excel block text-emerald-500 mb-1"></i>
                        <span class="text-[10px] font-bold">{{ __('finance.excel_data') }}</span>
                    </a>
                </div>
            </div>
        </div>
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm mt-8">
                <div class="flex justify-between items-end border-t border-slate-100 dark:border-slate-700 pt-8 mt-4">
                    <div class="text-center">
                        <div class="w-32 h-px bg-slate-300 dark:bg-slate-600 mb-2 mx-auto"></div>
                        <p class="text-[10px] font-black uppercase text-slate-400">{{ __('finance.financial_controller') }}</p>
                    </div>
                    <div class="text-center opacity-30">
                        <i class="fa-solid fa-stamp text-4xl text-slate-400 mb-1"></i>
                        <p class="text-[8px] font-bold uppercase">{{ __('finance.corporate_seal') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-32 h-px bg-slate-300 dark:bg-slate-600 mb-2 mx-auto"></div>
                        <p class="text-[10px] font-black uppercase text-slate-400">{{ __('finance.general_manager') }}</p>
                    </div>
                </div>
                <p class="text-[9px] text-slate-400 mt-6 text-center italic">{{ __('finance.generated_by_engine') }} - Timestamp: {{ now()->format('Y-m-d H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
