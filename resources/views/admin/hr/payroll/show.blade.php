@extends('layouts.admin')

@section('page_title', __('hr.payroll_details'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.payroll_details') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.payroll_details_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.payroll.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_payroll') }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Breakdown -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/20">
                    <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-money-check-dollar text-primary"></i> {{ __('hr.earnings_and_deductions') }}
                    </h6>
                    @if($payroll->status === 'approved')
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400">{{ __('common.approved') }}</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400">{{ __('common.pending') }}</span>
                    @endif
                </div>
                <div class="p-6">
                    <div class="space-y-4 text-sm">
                        
                        <!-- Earnings -->
                        <div class="flex justify-between items-center py-2 border-b border-slate-50 dark:border-slate-700/50">
                            <span class="font-bold text-slate-700 dark:text-slate-300">{{ __('hr.base_salary') }}</span>
                            <span class="font-medium text-slate-800 dark:text-white">{{ number_format($payroll->base_salary, 2) }} {{ $payroll->salary_currency }}</span>
                        </div>
                        
                        @foreach($payroll->allowances as $allowance)
                            @if($allowance['amount'] > 0)
                                <div class="flex justify-between items-center py-2 border-b border-slate-50 dark:border-slate-700/50">
                                    <span class="text-slate-600 dark:text-slate-400">{{ $allowance['name'] }}</span>
                                    <span class="font-medium text-emerald-600 dark:text-emerald-400">+{{ number_format($allowance['amount'], 2) }}</span>
                                </div>
                            @endif
                        @endforeach
                        
                        @if($payroll->overtime_amount > 0)
                            <div class="flex justify-between items-center py-2 border-b border-slate-50 dark:border-slate-700/50">
                                <span class="text-slate-600 dark:text-slate-400">{{ __('hr.overtime') }} ({{ $payroll->overtime_minutes_total }} {{ __('hr.mins') }})</span>
                                <span class="font-medium text-emerald-600 dark:text-emerald-400">+{{ number_format($payroll->overtime_amount, 2) }}</span>
                            </div>
                        @endif
                        
                        <div class="flex justify-between items-center py-3 bg-slate-50 dark:bg-slate-900/50 px-4 rounded-xl font-bold border border-slate-100 dark:border-slate-700 mt-2">
                            <span class="text-slate-800 dark:text-white uppercase tracking-wider text-xs">{{ __('hr.gross_salary') }}</span>
                            <span class="text-slate-800 dark:text-white">{{ number_format($payroll->gross_salary, 2) }}</span>
                        </div>
                        
                        <div class="my-6"></div>
                        
                        <!-- Deductions -->
                        <div class="flex justify-between items-center py-2 border-b border-slate-50 dark:border-slate-700/50">
                            <span class="text-rose-600 dark:text-rose-400">{{ __('hr.absence_deduction') }} ({{ $payroll->absent_days }} {{ __('hr.days') }})</span>
                            <span class="font-medium text-rose-600 dark:text-rose-400">-{{ number_format($payroll->deduction_absence, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-2 border-b border-slate-50 dark:border-slate-700/50">
                            <span class="text-rose-600 dark:text-rose-400">{{ __('hr.lateness_deduction') }} ({{ $payroll->late_minutes_total }} {{ __('hr.mins') }})</span>
                            <span class="font-medium text-rose-600 dark:text-rose-400">-{{ number_format($payroll->deduction_late, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-3 bg-rose-50 dark:bg-rose-900/10 px-4 rounded-xl font-bold border border-rose-100 dark:border-rose-900/30 mt-2">
                            <span class="text-rose-800 dark:text-rose-300 uppercase tracking-wider text-xs">{{ __('hr.total_deductions') }}</span>
                            <span class="text-rose-600 dark:text-rose-400">-{{ number_format($payroll->total_deductions, 2) }}</span>
                        </div>
                        
                        <!-- Total -->
                        <div class="flex justify-between items-center py-5 border-t-2 border-slate-200 dark:border-slate-600 mt-6">
                            <span class="text-xl font-black text-slate-800 dark:text-white">{{ __('hr.net_salary') }}</span>
                            <span class="text-2xl font-black text-primary">{{ number_format($payroll->net_salary, 2) }} {{ $payroll->salary_currency }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-span-1 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-user-circle text-slate-400"></i> {{ __('hr.employee_info') }}
                    </h6>
                </div>
                <div class="p-5">
                    <h5 class="text-lg font-bold text-slate-800 dark:text-white mb-1">{{ $payroll->employee->user->name }}</h5>
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $payroll->employee->job_title }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">{{ $payroll->employee->department->name }}</p>
                    
                    <hr class="my-4 border-slate-100 dark:border-slate-700">
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="font-medium text-slate-500 dark:text-slate-400">{{ __('common.period') }}:</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ date('F Y', mktime(0, 0, 0, $payroll->period_month, 1, $payroll->period_year)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-slate-500 dark:text-slate-400">{{ __('hr.total_work_days') }}:</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $payroll->total_work_days }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-slate-500 dark:text-slate-400">{{ __('hr.present_absent') }}:</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $payroll->present_days }} / {{ $payroll->absent_days }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-slate-500 dark:text-slate-400">{{ __('hr.leave_paid') }}:</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $payroll->leave_days_paid }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($payroll->status !== 'approved')
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-5">
                    <form action="{{ route('admin.hr.payroll.approve', ['subdomain' => $current_hotel->subdomain, 'payroll' => $payroll->id]) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i> {{ __('hr.approve_payroll') }}
                        </button>
                    </form>
                    <p class="text-xs text-center text-slate-400 mt-3">{{ __('hr.approve_payroll_desc') }}</p>
                </div>
            @else
                <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700/50 rounded-2xl p-5 text-center">
                    <i class="fas fa-check-circle text-3xl text-emerald-500 mb-2"></i>
                    <h6 class="font-bold text-emerald-800 dark:text-emerald-300">{{ __('hr.payroll_approved') }}</h6>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">{{ __('common.by') }} {{ $payroll->approver->name ?? __('common.system') }} {{ __('common.on') }} {{ $payroll->approved_at->format('M d, Y') }}</p>
                    
                    <a href="{{ route('admin.hr.payroll.slip', ['subdomain' => $current_hotel->subdomain, 'payroll' => $payroll->id]) }}" target="_blank" class="mt-4 w-full bg-white dark:bg-slate-800 hover:bg-emerald-500 hover:text-white dark:hover:bg-emerald-500 text-emerald-600 border border-emerald-200 dark:border-emerald-800 font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2 text-sm shadow-sm">
                        <i class="fas fa-download"></i> {{ __('hr.view_slip') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
