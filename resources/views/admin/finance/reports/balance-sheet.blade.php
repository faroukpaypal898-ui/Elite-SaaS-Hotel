@extends('layouts.admin')

@section('title', __('finance.balance_sheet'))

@section('content')
<div class="p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 dark:text-white">{{ __('finance.balance_sheet') }}</h1>
            <p class="text-slate-500">{{ __('finance.accounting_center_desc') }}</p>
        </div>
        <div class="flex gap-3">
            <div class="flex bg-white dark:bg-slate-800 p-1 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                <a href="{{ route('admin.finance.reports.balance-sheet', ['export' => 'pdf']) }}" class="px-3 py-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-file-pdf"></i> {{ __('PDF') }}
                </a>
                <div class="w-px bg-slate-100 dark:bg-slate-700 my-1 mx-1"></div>
                <a href="{{ route('admin.finance.reports.balance-sheet', ['export' => 'excel']) }}" class="px-3 py-1.5 rounded-lg text-emerald-500 hover:bg-emerald-50 transition text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-file-excel"></i> {{ __('Excel') }}
                </a>
            </div>
            <form action="{{ route('admin.finance.sync') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-black transition flex items-center gap-2">
                    <i class="fa-solid fa-rotate"></i> {{ __('nav.sync_data') }}
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Assets Section --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="bg-indigo-600 p-6 text-white flex justify-between items-center">
                <div>
                    <h3 class="font-black uppercase tracking-widest text-xs opacity-70">{{ __('finance.assets') }}</h3>
                    <p class="text-[10px] opacity-50">{{ __('finance.resources_owned') }}</p>
                </div>
                <span class="text-3xl font-black">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($data['assets']->sum('balance'), 2) }}</span>
            </div>
            <div class="p-4">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($data['assets'] as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                            <td class="p-4 text-slate-700 dark:text-slate-300 font-bold">{{ $item['name'] }}</td>
                            <td class="p-4 text-right font-mono font-bold text-slate-800 dark:text-white">{{ number_format($item['balance'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Liabilities & Equity Section --}}
        <div class="space-y-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="bg-rose-600 p-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="font-black uppercase tracking-widest text-xs opacity-70">{{ __('finance.liabilities') }}</h3>
                        <p class="text-[10px] opacity-50">{{ __('finance.obligations_external') }}</p>
                    </div>
                    <span class="text-2xl font-black">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($data['liabilities']->sum('balance'), 2) }}</span>
                </div>
                <div class="p-4">
                    <table class="w-full text-left">
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @foreach($data['liabilities'] as $item)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                                <td class="p-4 text-slate-700 dark:text-slate-300 font-bold">{{ $item['name'] }}</td>
                                <td class="p-4 text-right font-mono font-bold text-slate-800 dark:text-white">{{ number_format($item['balance'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="bg-emerald-600 p-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="font-black uppercase tracking-widest text-xs opacity-70">{{ __('finance.equity') }}</h3>
                        <p class="text-[10px] opacity-50">{{ __('finance.owners_interest') }}</p>
                    </div>
                    <span class="text-2xl font-black">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($data['equity']->sum('balance'), 2) }}</span>
                </div>
                <div class="p-4">
                    <table class="w-full text-left">
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @foreach($data['equity'] as $item)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/20 transition">
                                <td class="p-4 text-slate-700 dark:text-slate-300 font-bold">{{ $item['name'] }}</td>
                                <td class="p-4 text-right font-mono font-bold text-slate-800 dark:text-white">{{ number_format($item['balance'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- The Fundamental Accounting Equation Check --}}
    <div class="mt-8 p-6 rounded-3xl bg-slate-100 dark:bg-slate-900 border-2 border-dashed border-slate-200 dark:border-slate-700 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600">
                <i class="fa-solid fa-scale-balanced text-xl"></i>
            </div>
            <div>
                <h4 class="font-black text-slate-800 dark:text-white">{{ __('finance.financial_integrity') }}</h4>
                <p class="text-xs text-slate-500">{{ __('Assets = Liabilities + Equity') }}</p>
            </div>
        </div>
        <div class="flex items-center gap-6 font-mono font-black text-lg">
            <div class="text-indigo-600">{{ number_format($data['assets']->sum('balance'), 2) }}</div>
            <div class="text-slate-400">=</div>
            <div class="text-rose-500">{{ number_format($data['liabilities']->sum('balance'), 2) }}</div>
            <div class="text-slate-400">+</div>
            <div class="text-emerald-600">{{ number_format($data['equity']->sum('balance'), 2) }}</div>
            
            @php
                $isBalanced = round($data['assets']->sum('balance'), 2) === round($data['liabilities']->sum('balance') + $data['equity']->sum('balance'), 2);
            @endphp
            @if($isBalanced)
                <span class="ml-4 bg-emerald-500 text-white text-[10px] px-2 py-1 rounded-full uppercase tracking-widest">{{ __('finance.healthy</span>
            @else
                <span class="ml-4 bg-rose-500 text-white text-[10px] px-2 py-1 rounded-full uppercase tracking-widest">{{ __('finance.unbalanced') ?? 'Unbalanced' }}</span>
            @endif') }}
        </div>
    </div>
    {{-- Professional Footer --}}
    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm mt-8">
        <div class="flex justify-between items-end border-t border-slate-100 dark:border-slate-700 pt-8 mt-4">
            <div class="text-center">
                <div class="w-40 h-px bg-slate-300 dark:bg-slate-600 mb-2 mx-auto"></div>
                <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">{{ __('finance.financial_controller') }}</p>
            </div>
            <div class="text-center opacity-20">
                <i class="fa-solid fa-stamp text-5xl text-slate-400 mb-1"></i>
                <p class="text-[8px] font-bold uppercase tracking-[0.3em]">{{ __('finance.corporate_seal') }}</p>
            </div>
            <div class="text-center">
                <div class="w-40 h-px bg-slate-300 dark:bg-slate-600 mb-2 mx-auto"></div>
                <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">{{ __('finance.external_auditor') }}</p>
            </div>
        </div>
        <p class="text-[9px] text-slate-400 mt-8 text-center italic">{{ __('finance.generated_by_engine') }} Timestamp: {{ now()->toDateTimeString() }}</p>
    </div>
</div>
@endsection
