@extends('layouts.admin')

@section('page_title', __('nav.payroll'))

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('nav.payroll') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                {{ __('hr.salary_records_for') }} <strong>{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</strong>
            </p>
        </div>
        <form action="{{ route('admin.hr.payroll.generate', ['subdomain' => $current_hotel->subdomain]) }}" method="POST">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <button type="submit" class="flex items-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2.5 rounded-xl font-semibold text-sm transition shadow">
                <i class="fa-solid fa-wand-magic-sparkles"></i> {{ __('hr.generate_payroll') }}
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Month Navigator --}}
    <div class="flex items-center gap-3">
        @php
            $prevMonth = \Carbon\Carbon::create($year, $month, 1)->subMonth();
            $nextMonth = \Carbon\Carbon::create($year, $month, 1)->addMonth();
        @endphp
        <a href="{{ route('admin.hr.payroll.index', ['subdomain' => $current_hotel->subdomain, 'month' => $prevMonth->month, 'year' => $prevMonth->year]) }}"
           class="px-3 py-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-primary transition text-sm">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</span>
        <a href="{{ route('admin.hr.payroll.index', ['subdomain' => $current_hotel->subdomain, 'month' => $nextMonth->month, 'year' => $nextMonth->year]) }}"
           class="px-3 py-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-primary transition text-sm">
            <i class="fa-solid fa-chevron-right"></i>
        </a>
    </div>

    {{-- Summary Cards --}}
    @if($records->count())
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs text-slate-500 uppercase font-semibold tracking-wide">{{ __('hr.total_employees') }}</p>
            <p class="text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $records->count() }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs text-slate-500 uppercase font-semibold tracking-wide">{{ __('hr.gross_payroll') }}</p>
            <p class="text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ number_format($records->sum('gross_salary'), 2) }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs text-slate-500 uppercase font-semibold tracking-wide">{{ __('hr.total_deductions') }}</p>
            <p class="text-2xl font-bold text-rose-500 mt-1">-{{ number_format($records->sum('total_deductions'), 2) }}</p>
        </div>
        <div class="bg-gradient-to-br from-primary to-indigo-600 rounded-2xl p-5 shadow-sm">
            <p class="text-xs text-indigo-100 uppercase font-semibold tracking-wide">{{ __('hr.net_payroll') }}</p>
            <p class="text-2xl font-bold text-white mt-1">{{ number_format($records->sum('net_salary'), 2) }}</p>
        </div>
    </div>
    @endif

    {{-- Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <tr>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.employee') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('nav.attendance') }}</th>
                        <th class="text-right px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.base_salary') }}</th>
                        <th class="text-right px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.allowances') }}</th>
                        <th class="text-right px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.deductions') }}</th>
                        <th class="text-right px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.net_salary') }}</th>
                        <th class="text-center px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.status') }}</th>
                        <th class="text-center px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($records as $record)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-indigo-600 flex items-center justify-center text-white text-sm font-bold">
                                    {{ strtoupper(substr($record->employee->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $record->employee->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $record->employee->department->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex gap-3 text-xs">
                                <span class="text-emerald-600 dark:text-emerald-400 font-semibold">P: {{ $record->present_days }}</span>
                                <span class="text-rose-500 font-semibold">A: {{ $record->absent_days }}</span>
                                <span class="text-sky-500 font-semibold">L: {{ $record->leave_days_paid }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-right text-slate-700 dark:text-slate-200 font-medium">
                            {{ number_format($record->base_salary, 2) }}
                            <span class="text-xs text-slate-400 ml-1">{{ $record->salary_currency }}</span>
                        </td>
                        <td class="px-5 py-4 text-right text-emerald-600 dark:text-emerald-400 font-medium">
                            +{{ number_format(collect($record->allowances)->sum('amount') + $record->overtime_amount, 2) }}
                        </td>
                        <td class="px-5 py-4 text-right text-rose-500 font-medium">
                            -{{ number_format($record->total_deductions, 2) }}
                        </td>
                        <td class="px-5 py-4 text-right">
                            <span class="font-bold text-slate-800 dark:text-white text-base">{{ number_format($record->net_salary, 2) }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            @php
                                $statusColors = [
                                    'draft' => 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300',
                                    'approved' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400',
                                    'paid' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400',
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$record->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ strtoupper($record->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.hr.payroll.show', ['subdomain' => $current_hotel->subdomain, 'payroll' => $record->id]) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-primary hover:text-white transition"
                                   title="{{ __('common.view_details') }}">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.hr.payroll.slip', ['subdomain' => $current_hotel->subdomain, 'payroll' => $record->id]) }}"
                                   target="_blank"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-emerald-500 hover:text-white transition"
                                   title="{{ __('hr.print_slip') }}">
                                    <i class="fa-solid fa-file-invoice-dollar text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-20 text-slate-400">
                            <i class="fa-solid fa-money-check-dollar text-5xl mb-4 block opacity-30"></i>
                            <p class="font-semibold text-lg">{{ __('hr.no_payroll_records') }}</p>
                            <p class="text-sm mt-1 mb-5">{{ __('hr.click_generate_payroll_desc') }}</p>
                            <form action="{{ route('admin.hr.payroll.generate', ['subdomain' => $current_hotel->subdomain]) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="month" value="{{ $month }}">
                                <input type="hidden" name="year" value="{{ $year }}">
                                <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-primary-hover transition">
                                    <i class="fa-solid fa-wand-magic-sparkles mr-2"></i> {{ __('hr.generate_now') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


