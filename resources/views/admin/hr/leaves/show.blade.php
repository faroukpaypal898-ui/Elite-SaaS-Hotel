@extends('layouts.admin')

@section('page_title', __('hr.leave_details'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.leave_details') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.leave_details_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.leaves.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_list') }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/20">
                    <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-file-invoice text-primary"></i> {{ __('hr.request_information') }}
                    </h6>
                    @php
                        $statusColors = [
                            'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
                            'dept_approved' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400',
                            'hr_approved' => 'bg-primary/10 text-primary dark:bg-primary/20 dark:text-primary-400',
                            'approved' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400',
                            'rejected' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400'
                        ];
                        $color = $statusColors[$leave->status] ?? 'bg-slate-100 text-slate-600';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $color }}">
                        {{ str_replace('_', ' ', $leave->status) }}
                    </span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('common.employee') }}</label>
                            <p class="text-lg font-bold text-slate-800 dark:text-white">{{ $leave->employee->user->name }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $leave->employee->job_title }} | {{ $leave->employee->department->name }}</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('hr.leave_type') ?? 'Leave Type' }}</label>
                            <p class="text-lg font-bold text-slate-800 dark:text-white uppercase">{{ __('hr.' . $leave->type) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('common.period') }}</label>
                            <p class="text-base font-bold text-slate-800 dark:text-white">
                                {{ $leave->from_date->format('M d, Y') }} <span class="text-slate-400 font-normal mx-1">{{ __('common.to') }}</span> {{ $leave->to_date->format('M d, Y') }}
                            </p>
                            <p class="text-sm font-semibold text-primary mt-1">{{ __('hr.total') }}: {{ number_format($leave->total_days, 1) }} {{ __('hr.days') }}</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('common.reason') ?? 'Reason' }}</label>
                            <p class="text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/30 p-3 rounded-xl border border-slate-100 dark:border-slate-700">
                                {{ $leave->reason ?? __('hr.no_reason_provided') }}
                            </p>
                        </div>
                    </div>

                    <hr class="my-6 border-slate-100 dark:border-slate-700">

                    <!-- Approval Workflow -->
                    <h6 class="font-bold text-slate-700 dark:text-slate-200 mb-4 flex items-center gap-2">
                        <i class="fas fa-timeline text-slate-400"></i> {{ __('hr.approval_history') }}
                    </h6>
                    <div class="space-y-4">
                        @if($leave->dept_approved_at)
                            <div class="bg-sky-50 dark:bg-sky-900/20 border-l-4 border-sky-500 p-4 rounded-r-xl text-sm">
                                <div class="font-bold text-sky-800 dark:text-sky-300">{{ __('hr.dept_approved') }} <span class="font-normal text-sky-600 dark:text-sky-400">{{ __('common.by') }} {{ $leave->deptManager->name ?? __('common.manager') }} {{ __('common.on') }} {{ $leave->dept_approved_at->format('M d, Y H:i') }}</span></div>
                                @if($leave->dept_notes) <div class="mt-2 text-sky-700 dark:text-sky-400 italic">"{{ $leave->dept_notes }}"</div> @endif
                            </div>
                        @endif

                        @if($leave->hr_approved_at)
                            <div class="bg-primary/10 dark:bg-primary/20 border-l-4 border-primary p-4 rounded-r-xl text-sm">
                                <div class="font-bold text-primary-800 dark:text-primary-300">{{ __('hr.hr_approved') }} <span class="font-normal text-primary-600 dark:text-primary-400">{{ __('common.by') }} {{ $leave->hrManager->name ?? __('common.hr') }} {{ __('common.on') }} {{ $leave->hr_approved_at->format('M d, Y H:i') }}</span></div>
                                @if($leave->hr_notes) <div class="mt-2 text-primary-700 dark:text-primary-400 italic">"{{ $leave->hr_notes }}"</div> @endif
                            </div>
                        @endif

                        @if($leave->admin_approved_at)
                            <div class="bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 p-4 rounded-r-xl text-sm">
                                <div class="font-bold text-emerald-800 dark:text-emerald-300">{{ __('hr.admin_approved') }} <span class="font-normal text-emerald-600 dark:text-emerald-400">{{ __('common.by') }} {{ $leave->admin->name ?? __('common.admin') }} {{ __('common.on') }} {{ $leave->admin_approved_at->format('M d, Y H:i') }}</span></div>
                                @if($leave->admin_notes) <div class="mt-2 text-emerald-700 dark:text-emerald-400 italic">"{{ $leave->admin_notes }}"</div> @endif
                            </div>
                        @endif

                        @if($leave->rejected_at)
                            <div class="bg-rose-50 dark:bg-rose-900/20 border-l-4 border-rose-500 p-4 rounded-r-xl text-sm">
                                <div class="font-bold text-rose-800 dark:text-rose-300">{{ __('hr.rejected') }} <span class="font-normal text-rose-600 dark:text-rose-400">{{ __('common.by') }} {{ $leave->rejector->name ?? __('common.user') }} {{ __('common.on') }} {{ $leave->rejected_at->format('M d, Y H:i') }}</span></div>
                                <div class="mt-2 text-rose-700 dark:text-rose-400"><span class="font-bold">{{ __('common.reason') ?? 'Reason' }}:</span> {{ $leave->rejection_reason }}</div>
                            </div>
                        @endif
                        
                        @if(!$leave->dept_approved_at && !$leave->hr_approved_at && !$leave->admin_approved_at && !$leave->rejected_at)
                            <div class="text-center py-6 text-slate-400 text-sm">
                                {{ __('hr.no_approvals_yet') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-span-1 space-y-6">
            @if($leave->status !== 'approved' && $leave->status !== 'rejected')
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                        <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <i class="fas fa-clipboard-check text-emerald-500"></i> {{ __('common.actions') }}
                        </h6>
                    </div>
                    <div class="p-5">
                        <form action="{{ route('admin.hr.leaves.approve', ['subdomain' => $current_hotel->subdomain, 'leave' => $leave->id]) }}" method="POST" class="mb-6">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.approval_level') }}</label>
                                <select name="level" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-emerald-500 focus:border-emerald-500 mb-3" required>
                                    @if($leave->status === 'pending') <option value="dept">{{ __('hr.dept_manager_approval') }}</option> @endif
                                    @if($leave->status === 'dept_approved' || $leave->status === 'pending') <option value="hr">{{ __('hr.hr_manager_approval') }}</option> @endif
                                    <option value="admin">{{ __('hr.final_admin_approval') }}</option>
                                </select>
                                <textarea name="notes" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-emerald-500 focus:border-emerald-500 p-3" rows="2" placeholder="{{ __('hr.optional_notes') }}"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                                <i class="fas fa-check"></i> {{ __('hr.approve_request') }}
                            </button>
                        </form>

                        <hr class="my-6 border-slate-100 dark:border-slate-700">

                        <form action="{{ route('admin.hr.leaves.reject', ['subdomain' => $current_hotel->subdomain, 'leave' => $leave->id]) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-bold text-rose-600 dark:text-rose-400 mb-2">{{ __('hr.rejection_reason') }}</label>
                                <textarea name="reason" class="w-full rounded-xl border-rose-200 dark:border-rose-900/50 dark:bg-rose-900/10 dark:text-white text-sm focus:ring-rose-500 focus:border-rose-500 p-3" rows="3" required placeholder="{{ __('hr.required_for_rejection') }}"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-rose-50 hover:bg-rose-500 hover:text-white text-rose-600 border border-rose-200 dark:border-rose-800 dark:bg-rose-900/20 font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                <i class="fas fa-xmark"></i> {{ __('hr.reject_request') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="bg-slate-800 dark:bg-slate-900 rounded-2xl shadow-sm text-white overflow-hidden relative">
                <div class="absolute -right-6 -top-6 text-slate-700 opacity-20">
                    <i class="fas fa-chart-pie text-9xl"></i>
                </div>
                <div class="p-5 border-b border-slate-700 relative z-10">
                    <h6 class="font-bold flex items-center gap-2">
                        <i class="fas fa-scale-balanced text-indigo-400"></i> {{ __('hr.balance_summary') }}
                    </h6>
                </div>
                <div class="p-5 relative z-10">
                    <p class="text-xs text-slate-400 mb-4">{{ __('hr.balance_summary_desc') }}</p>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center pb-2 border-b border-slate-700">
                            <span class="text-sm font-medium text-slate-300">{{ __('hr.annual_balance') }}:</span>
                            <span class="font-black text-emerald-400">21.5 {{ __('hr.days') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-slate-300">{{ __('hr.used_this_year') }}:</span>
                            <span class="font-black text-amber-400">4 {{ __('hr.days') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
