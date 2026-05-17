@extends('layouts.admin')

@section('page_title', __('hr.attendance_report'))

@section('content')
<div class="p-6 space-y-6">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.attendance_report') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.attendance_report_desc') }} {{ \Carbon\Carbon::parse($fromDate)->format('M d, Y') }} {{ __('common.to') }} {{ \Carbon\Carbon::parse($toDate)->format('M d, Y') }}.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.hr.reports.dashboard', ['subdomain' => $current_hotel->subdomain]) }}" class="px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition font-bold text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-pie"></i> {{ __('hr.hr_dashboard') }}
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 text-white rounded-xl shadow transition font-bold text-sm flex items-center gap-2">
                <i class="fa-solid fa-print"></i> {{ __('common.print') }}
            </button>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden no-print">
        <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
            <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-filter text-primary"></i> {{ __('hr.filter_report') }}
            </h6>
        </div>
        <div class="p-5">
            <form action="{{ route('admin.hr.reports.attendance', ['subdomain' => $current_hotel->subdomain]) }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.from_date') }}</label>
                    <input type="date" name="from" value="{{ $fromDate }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary">
                </div>
                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.to_date') }}</label>
                    <input type="date" name="to" value="{{ $toDate }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary">
                </div>
                <div class="w-full md:w-auto">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-2.5 px-6 rounded-xl shadow transition flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> {{ __('hr.generate') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden print-border">
        <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/20">
            <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-list text-slate-400"></i> {{ __('hr.attendance_records') }}
            </h6>
            <span class="px-3 py-1 bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 rounded-full text-xs font-bold">{{ $logs->count() }} {{ __('hr.records_found') }}</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                <thead class="text-xs uppercase bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700 font-black tracking-widest">
                    <tr>
                        <th class="px-6 py-4">{{ __('common.date') }}</th>
                        <th class="px-6 py-4">{{ __('common.employee') }}</th>
                        <th class="px-6 py-4">{{ __('common.department') }}</th>
                        <th class="px-6 py-4">{{ __('hr.clock_in') }}</th>
                        <th class="px-6 py-4">{{ __('hr.clock_out') }}</th>
                        <th class="px-6 py-4">{{ __('common.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/20 transition">
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($log->attendance_date)->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 dark:text-white">{{ $log->employee->user->name }}</div>
                                <div class="text-xs text-slate-400">{{ $log->employee->employee_code }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium">{{ $log->employee->department->name ?? __('common.na') ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-mono font-medium {{ $log->clock_in ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400' }}">
                                {{ $log->clock_in ? \Carbon\Carbon::parse($log->clock_in)->format('H:i') : '--:--' }}
                            </td>
                            <td class="px-6 py-4 font-mono font-medium {{ $log->clock_out ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400' }}">
                                {{ $log->clock_out ? \Carbon\Carbon::parse($log->clock_out)->format('H:i') : '--:--' }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'present' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400',
                                        'late' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
                                        'absent' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400',
                                        'half_day' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400'
                                    ];
                                    $color = $statusColors[$log->status] ?? 'bg-slate-100 text-slate-600';
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $color }}">
                                    {{ __('hr.' . $log->status) ?? str_replace('_', ' ', $log->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <i class="fas fa-folder-open text-4xl mb-3 opacity-50"></i>
                                <p class="font-medium text-sm">{{ __('hr.no_attendance_records') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body { background: white !important; }
        .no-print { display: none !important; }
        .print-border { border: 1px solid #e2e8f0 !important; box-shadow: none !important; }
        /* Prevent elements from being hidden in print mode */
        table { color: black !important; }
        td, th { border-color: #e2e8f0 !important; }
    }
</style>
@endsection
