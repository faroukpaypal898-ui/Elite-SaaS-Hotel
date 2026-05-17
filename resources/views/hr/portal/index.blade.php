@extends('layouts.admin')

@section('page_title', 'Employee Portal')

@section('content')
<div class="p-6 space-y-6">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-primary to-indigo-600 rounded-3xl p-8 shadow-lg text-white">
        <h1 class="text-3xl font-black mb-2">Welcome back, {{ auth()->user()->name }}!</h1>
        <p class="text-indigo-100 font-medium">Employee Portal | <span class="text-white font-bold">{{ $employee->job_title }}</span> | {{ $employee->department->name }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Attendance Highlights -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex flex-col">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700">
                <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-clock text-primary"></i> Attendance Highlights
                </h6>
            </div>
            <div class="p-5 flex-1">
                <div class="space-y-4">
                    @forelse($recentAttendance as $log)
                        <div class="flex justify-between items-center pb-4 border-b border-slate-50 dark:border-slate-700/50 last:border-0 last:pb-0">
                            <div>
                                <div class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $log->attendance_date->format('D, M d') }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    <i class="fa-regular fa-clock mr-1"></i>
                                    {{ $log->clock_in ? $log->clock_in->format('H:i') : '--' }} - {{ $log->clock_out ? $log->clock_out->format('H:i') : '--' }}
                                </div>
                            </div>
                            @php
                                $statusColors = [
                                    'present' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400',
                                    'late' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
                                    'absent' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400'
                                ];
                                $color = $statusColors[$log->status] ?? 'bg-slate-100 text-slate-600';
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $color }}">
                                {{ $log->status }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400">
                            <p>No recent records.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="p-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                <a href="{{ route('hr.portal.attendance', ['subdomain' => $current_hotel->subdomain]) }}" class="block text-center text-sm font-semibold text-primary hover:text-primary-hover transition">View Full History</a>
            </div>
        </div>

        <!-- Salary Slips -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex flex-col">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700">
                <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-money-check-dollar text-emerald-500"></i> Salary Slips
                </h6>
            </div>
            <div class="p-5 flex-1">
                <div class="space-y-3">
                    @forelse($recentPayroll as $record)
                        <a href="{{ route('admin.hr.payroll.slip', ['subdomain' => $current_hotel->subdomain, 'payroll' => $record->id]) }}" target="_blank" class="flex justify-between items-center p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/50 border border-slate-100 dark:border-slate-700 transition group">
                            <div>
                                <div class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ date('F Y', mktime(0, 0, 0, $record->period_month, 1, $record->period_year)) }}</div>
                                <div class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 mt-1">Net: {{ number_format($record->net_salary, 2) }} {{ $record->salary_currency }}</div>
                            </div>
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition">
                                <i class="fas fa-download text-xs"></i>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-6 text-slate-400">
                            <p>No slips available yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="p-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                <a href="{{ route('hr.portal.payroll', ['subdomain' => $current_hotel->subdomain]) }}" class="block text-center text-sm font-semibold text-primary hover:text-primary-hover transition">View All Slips</a>
            </div>
        </div>

        <!-- Leave Requests -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex flex-col">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700">
                <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-plane-departure text-sky-500"></i> Leave Requests
                </h6>
            </div>
            <div class="p-5 flex-1">
                <a href="{{ route('admin.hr.leaves.create', ['subdomain' => $current_hotel->subdomain]) }}" class="w-full flex justify-center items-center gap-2 bg-sky-50 hover:bg-sky-100 dark:bg-sky-900/20 dark:hover:bg-sky-900/40 text-sky-600 dark:text-sky-400 border border-sky-100 dark:border-sky-800 font-bold py-2.5 px-4 rounded-xl transition mb-6 text-sm shadow-sm">
                    <i class="fas fa-plus"></i> Request Leave
                </a>
                
                <h6 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Pending Requests</h6>
                <div class="space-y-4">
                    @forelse($pendingLeaves as $leave)
                        <div class="pb-4 border-b border-slate-50 dark:border-slate-700/50 last:border-0 last:pb-0">
                            <div class="flex justify-between items-start mb-1">
                                <div class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ strtoupper($leave->type) }}</div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400">PENDING</span>
                            </div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $leave->from_date->format('M d') }} - {{ $leave->to_date->format('M d') }}
                                <span class="mx-1">&bull;</span>
                                {{ number_format($leave->total_days, 1) }} days
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-slate-400 text-sm">
                            <p>No pending requests.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
