@extends('layouts.admin')

@section('page_title', __('nav.attendance'))

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 ">{{ __('nav.attendance') }}</h1>
            <p class="text-sm text-slate-500  mt-1">{{ __('hr.monitoring_attendance') }} {{ \Carbon\Carbon::parse($date)->format('l, F j Y') }}</p>
        </div>
        <a href="{{ route('admin.hr.attendance.create', ['subdomain' => $current_hotel->subdomain]) }}"
           class="flex items-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2.5 rounded-xl font-semibold text-sm transition shadow">
            <i class="fa-solid fa-plus"></i> {{ __('hr.manual_clock') }}
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-700 text-rose-800 dark:text-rose-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-100 dark:bg-sky-900/40 flex items-center justify-center">
                <i class="fa-solid fa-clipboard-list text-sky-500 text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500  uppercase font-semibold tracking-wide">{{ __('hr.total_logs') }}</p>
                <p class="text-2xl font-bold text-slate-800 ">{{ $stats['total'] }}</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center">
                <i class="fa-solid fa-circle-check text-emerald-500 text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500  uppercase font-semibold tracking-wide">{{ __('hr.on_time') }}</p>
                <p class="text-2xl font-bold text-slate-800 ">{{ $stats['present'] }}</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center">
                <i class="fa-solid fa-clock text-amber-500 text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500  uppercase font-semibold tracking-wide">{{ __('hr.late_arrivals') }}</p>
                <p class="text-2xl font-bold text-slate-800 ">{{ $stats['late'] }}</p>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-slate-100 dark:border-slate-700">
        <form action="{{ route('admin.hr.attendance.index', ['subdomain' => $current_hotel->subdomain]) }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <i class="fa-regular fa-calendar text-slate-400"></i>
                <input type="date" name="date" value="{{ $date }}"
                    class="text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg px-3 py-2 text-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <select name="branch_id" class="text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg px-3 py-2 text-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">{{ __('common.all') }}</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
            <select name="department_id" class="text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg px-3 py-2 text-slate-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">{{ __('common.all') }}</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary-hover transition">
                <i class="fa-solid fa-filter mr-1"></i> {{ __('common.filter') }}
            </button>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <tr>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('common.employee') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('common.department') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('hr.expected') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('hr.clock_in') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('hr.clock_out') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('hr.late_min') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 ">{{ __('common.status') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 "></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($log->employee->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 ">{{ $log->employee->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $log->employee->employee_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-600 ">{{ $log->employee->department->name }}</td>
                        <td class="px-5 py-4 text-slate-500  text-xs">
                            <span>{{ __('hr.in') }}: {{ $log->expected_clock_in ?? '--' }}</span><br>
                            <span>{{ __('hr.out') }}: {{ $log->expected_clock_out ?? '--' }}</span>
                        </td>
                        <td class="px-5 py-4">
                            @if($log->clock_in)
                                <span class="font-semibold text-primary">{{ $log->clock_in->format('H:i') }}</span>
                                <p class="text-xs text-slate-400">{{ $log->clock_in_method }}</p>
                            @else
                                <span class="text-rose-400 text-xs font-medium">{{ __('hr.not_in') }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($log->clock_out)
                                <span class="font-semibold text-slate-800 ">{{ $log->clock_out->format('H:i') }}</span>
                                <p class="text-xs text-slate-400">{{ $log->clock_out_method }}</p>
                            @else
                                <span class="text-slate-400 text-xs">--:--</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($log->late_minutes > 0)
                                <span class="text-amber-500 font-bold">{{ $log->late_minutes }}</span>
                            @else
                                <span class="text-emerald-500 font-semibold">0</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @php
                                $colors = [
                                    'present' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400',
                                    'late' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
                                    'absent' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400',
                                    'on_leave' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400',
                                ];
                                $color = $colors[$log->status] ?? 'bg-slate-100 text-slate-600';
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $color }}">
                                {{ ucfirst(__('common.' . $log->status)) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.hr.attendance.show', ['subdomain' => $current_hotel->subdomain, 'attendance' => $log->id]) }}"
                               class="text-slate-400 hover:text-primary transition">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-16 text-slate-400">
                            <i class="fa-regular fa-clock text-4xl mb-3 block"></i>
                            <p class="font-medium">{{ __('hr.no_attendance') }}</p>
                            <p class="text-sm mt-1">{{ __('hr.try_different_date') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-700">
            {{ $logs->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection



