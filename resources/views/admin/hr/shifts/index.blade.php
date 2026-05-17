@extends('layouts.admin')

@section('page_title', __('nav.shifts'))

@section('content')
<div class="p-6 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('nav.shifts') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.shift_management_desc') }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.hr.shifts.assign', ['subdomain' => $current_hotel->subdomain]) }}" class="flex items-center gap-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl font-semibold text-sm transition shadow-sm">
                <i class="fas fa-calendar-check"></i> {{ __('hr.assign_shift') }}
            </a>
            <a href="{{ route('admin.hr.shifts.create', ['subdomain' => $current_hotel->subdomain]) }}" class="flex items-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2.5 rounded-xl font-semibold text-sm transition shadow">
                <i class="fas fa-plus"></i> {{ __('hr.create_new_shift') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/20">
            <h6 class="font-bold text-slate-700 dark:text-slate-200">{{ __('hr.active_shifts') }}</h6>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <tr>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.name') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.branch_dept') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.time_range') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.days') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.break') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.status') }}</th>
                        <th class="text-center px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($shifts as $shift)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full shadow-sm" style="background-color: {{ $shift->color ?? '#4e73df' }};"></span>
                                    <span class="font-semibold text-slate-800 dark:text-white">{{ $shift->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-700 dark:text-slate-200">{{ $shift->branch->name }}</div>
                                @if($shift->department)
                                    <div class="text-xs text-slate-400">{{ $shift->department->name }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">
                                        {{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}
                                    </span>
                                    @if($shift->is_overnight)
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400">{{ __('hr.overnight') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $days = [1 => __('hr.mon'), 2 => __('hr.tue'), 3 => __('hr.wed'), 4 => __('hr.thu'), 5 => __('hr.fri'), 6 => __('hr.sat'), 7 => __('hr.sun')];
                                        $shiftDays = is_string($shift->days_of_week) ? json_decode($shift->days_of_week, true) : $shift->days_of_week;
                                    @endphp
                                    @foreach($shiftDays as $day)
                                        @php
                                            $displayText = isset($days[$day]) ? $days[$day] : (is_string($day) ? substr($day, 0, 3) : $day);
                                        @endphp
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400">{{ $displayText }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $shift->break_duration_minutes }} {{ __('hr.mins') }}
                            </td>
                            <td class="px-5 py-4">
                                @if($shift->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400">{{ __('common.active') ?? 'Active' }}</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ __('common.inactive') ?? 'Inactive' }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.hr.shifts.edit', ['subdomain' => $current_hotel->subdomain, 'shift' => $shift->id]) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-primary hover:text-white transition">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.hr.shifts.destroy', ['subdomain' => $current_hotel->subdomain, 'shift' => $shift->id]) }}" method="POST" onsubmit="return confirm('{{ __('common.are_you_sure') ?? 'Are you sure?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-rose-500 hover:text-white transition">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="fas fa-calendar-times text-4xl mb-3 block opacity-50"></i>
                                <p>{{ __('hr.no_shifts_defined') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($shifts->hasPages())
        <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-700">
            {{ $shifts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
