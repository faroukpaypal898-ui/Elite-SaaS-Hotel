@extends('layouts.admin')

@section('page_title', __('hr.attendance_details'))

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.hr.attendance.index', ['subdomain' => $current_hotel->subdomain]) }}" 
               class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center text-slate-400 hover:text-primary transition shadow-sm border border-slate-100 dark:border-slate-700">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.attendance_details') }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.record_for') }} {{ $attendance->attendance_date->format('l, F j Y') }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
             @php
                $colors = [
                    'present' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400',
                    'late' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
                    'absent' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400',
                    'on_leave' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400',
                ];
                $color = $colors[$attendance->status] ?? 'bg-slate-100 text-slate-600';
            @endphp
            <span class="px-4 py-1.5 rounded-full text-sm font-semibold {{ $color }}">
                {{ ucfirst(__('common.' . $attendance->status)) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Employee & General Info --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <div class="flex flex-col items-center text-center mb-6">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-primary to-indigo-600 flex items-center justify-center text-white text-3xl font-bold mb-4">
                        {{ strtoupper(substr($attendance->employee->user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white">{{ $attendance->employee->user->name }}</h2>
                    <p class="text-primary font-semibold text-sm">{{ $attendance->employee->job_title ?? __('common.employee') }}</p>
                    <p class="text-slate-400 text-xs mt-1">{{ $attendance->employee->employee_code }}</p>
                </div>

                <div class="space-y-4 pt-6 border-t border-slate-50 dark:border-slate-700/50">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 dark:text-slate-400">{{ __('common.department') }}</span>
                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $attendance->employee->department->name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 dark:text-slate-400">{{ __('common.branch') }}</span>
                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $attendance->branch->name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 dark:text-slate-400">{{ __('common.date') }}</span>
                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $attendance->attendance_date->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-primary"></i>
                    {{ __('hr.audit_info') }}
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 dark:text-slate-400">{{ __('hr.logged_by') }}</span>
                        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $attendance->logger->name ?? __('common.system') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 dark:text-slate-400">{{ __('common.created_at') }}</span>
                        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $attendance->created_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Attendance Details --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Timing Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center">
                            <i class="fa-solid fa-right-to-bracket text-emerald-500"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 dark:text-white">{{ __('hr.clock_in') }}</h4>
                            <p class="text-xs text-slate-500">{{ __('hr.arrival_tracking') }}</p>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $attendance->clock_in ? $attendance->clock_in->format('H:i') : '--:--' }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ __('common.method') }}: {{ $attendance->clock_in_method ?? __('common.na') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500 uppercase font-semibold">{{ __('hr.expected') }}</p>
                            <p class="font-bold text-slate-700 dark:text-slate-300">{{ $attendance->expected_clock_in ?? '--:--' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-900/40 flex items-center justify-center">
                            <i class="fa-solid fa-right-from-bracket text-rose-500"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 dark:text-white">{{ __('hr.clock_out') }}</h4>
                            <p class="text-xs text-slate-500">{{ __('hr.departure_tracking') }}</p>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '--:--' }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ __('common.method') }}: {{ $attendance->clock_out_method ?? __('common.na') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500 uppercase font-semibold">{{ __('hr.expected') }}</p>
                            <p class="font-bold text-slate-700 dark:text-slate-300">{{ $attendance->expected_clock_out ?? '--:--' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Metrics Breakdown --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 dark:text-white">{{ __('hr.time_metrics') }}</h3>
                    <span class="text-xs text-slate-500 font-medium bg-slate-50 dark:bg-slate-700 px-2.5 py-1 rounded-lg">{{ __('hr.calculated_in_minutes') }}</span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-semibold mb-1">{{ __('hr.late_arrival') }}</p>
                            <p class="text-2xl font-bold {{ $attendance->late_minutes > 0 ? 'text-amber-500' : 'text-emerald-500' }}">
                                {{ $attendance->late_minutes ?? 0 }} <span class="text-sm font-normal text-slate-400">{{ __('hr.min') }}</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-semibold mb-1">{{ __('hr.early_departure') }}</p>
                            <p class="text-2xl font-bold {{ $attendance->early_departure_minutes > 0 ? 'text-rose-500' : 'text-slate-800 dark:text-white' }}">
                                {{ $attendance->early_departure_minutes ?? 0 }} <span class="text-sm font-normal text-slate-400">{{ __('hr.min') }}</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-semibold mb-1">{{ __('hr.overtime') }}</p>
                            <p class="text-2xl font-bold text-indigo-500">
                                {{ $attendance->overtime_minutes ?? 0 }} <span class="text-sm font-normal text-slate-400">{{ __('hr.min') }}</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-semibold mb-1">{{ __('hr.break_time') }}</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">
                                {{ $attendance->break_minutes ?? 0 }} <span class="text-sm font-normal text-slate-400">{{ __('hr.min') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-comment-dots text-primary"></i>
                    {{ __('common.notes') }}
                </h3>
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4 min-h-[100px]">
                    @if($attendance->notes)
                        <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed">{{ $attendance->notes }}</p>
                    @else
                        <p class="text-slate-400 text-sm italic">{{ __('hr.no_notes_desc') }}</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
