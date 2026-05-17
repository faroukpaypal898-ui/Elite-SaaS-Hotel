@extends('layouts.admin')

@section('title', __('fb.team_attendance'))
@section('page_title', __('fb.team_attendance'))

@section('content')
<div class="space-y-8">
    {{-- Leave Requests Section --}}
    @if($pendingLeaves->count() > 0)
    <div class="bg-white dark:bg-slate-800 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 bg-amber-50 dark:bg-amber-900/20 border-b border-amber-100 dark:border-amber-800 flex justify-between items-center">
            <h3 class="text-sm font-black text-amber-900 dark:text-amber-400 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left"></i>
                {{ __('hr.leave_requests') }} ({{ $pendingLeaves->count() }})
            </h3>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($pendingLeaves as $leave)
            <div class="p-6 flex justify-between items-center hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $leave->employee->user->name }}</p>
                        <p class="text-[10px] text-slate-500 font-medium uppercase tracking-widest">{{ $leave->leave_type }} | {{ $leave->total_days }} {{ __('common.days') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.hr.leaves.show', $leave->id) }}" class="px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all">
                        {{ __('common.view') }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Team Attendance Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-lg font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ __('fb.team_attendance') }}</h3>
            <span class="px-4 py-1 bg-slate-100 dark:bg-slate-900 text-slate-500 rounded-full text-[10px] font-black uppercase tracking-widest">{{ now()->translatedFormat('d M Y') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50">
                        <th class="px-8 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.employee') }}</th>
                        <th class="px-8 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hr.job_title') }}</th>
                        <th class="px-8 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.status') }}</th>
                        <th class="px-8 py-4 text-end text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hr.in') }} / {{ __('hr.out') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @foreach($staff as $emp)
                    @php $att = $attendanceToday->get($emp->id); @endphp
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-all">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-black">
                                    {{ substr($emp->user->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $emp->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-xs text-slate-500 font-medium">{{ $emp->jobTitle->name ?? 'N/A' }}</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($att)
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest
                                    {{ $att->status == 'present' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ __('hr.'.$att->status) }}
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-400 text-[9px] font-black uppercase tracking-widest">
                                    {{ __('hr.not_in
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-end">
                            <div class="text-xs font-mono font-bold text-slate-600 dark:text-slate-400">
                                {{ $att && $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('H:i') : '--:--' }} 
                                <span class="text-slate-300 mx-1">|</span>
                                {{ $att && $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('H:i') : '--:--' }}
                            </div>
                        </td>
                    </tr>
                    @endforeach') }}
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
