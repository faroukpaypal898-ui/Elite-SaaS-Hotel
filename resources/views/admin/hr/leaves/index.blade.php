@extends('layouts.admin')

@section('title', __('nav.leave_requests'))
@section('page_title', __('nav.leave_requests'))

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('nav.leave_requests') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('hr.manage_leave_desc') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.hr.leaves.create') }}" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3 whitespace-nowrap">
                <i class="fa-solid fa-plus"></i> {{ __('hr.submit_leave_request') }}
            </a>
        </div>
    </div>

    {{-- Content --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.employee') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.type') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.period') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.days') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.status') }}</th>
                        <th class="px-8 py-6 rtl:text-left ltr:text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($requests as $leave)
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/50 transition-all">
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-black text-sm shadow-inner border-2 border-white dark:border-slate-700 uppercase">
                                    {{ substr($leave->employee->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-black text-slate-900 dark:text-white group-hover:text-primary transition-colors">{{ $leave->employee->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ $leave->employee->department->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-primary/10 text-primary">
                                {{ strtoupper($leave->type) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">{{ $leave->from_date->format('M d, Y') }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ __('common.to') }} {{ $leave->to_date->format('M d, Y') }}</div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <span class="text-sm font-black text-slate-900 dark:text-white">{{ number_format($leave->total_days, 1) }}</span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                    'dept_approved' => 'bg-sky-50 text-sky-600 border-sky-100',
                                    'hr_approved' => 'bg-primary/5 text-primary border-primary/10',
                                    'approved' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    'rejected' => 'bg-rose-50 text-rose-600 border-rose-100'
                                ];
                                $colorClass = $statusColors[$leave->status] ?? 'bg-slate-50 text-slate-600 border-slate-100';
                            @endphp
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $colorClass }}">
                                {{ str_replace('_', ' ', $leave->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-left ltr:text-right">
                            <div class="flex items-center rtl:justify-start ltr:justify-end gap-2">
                                <a href="{{ route('admin.hr.leaves.show', $leave) }}" class="w-10 h-10 rounded-2xl bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-primary hover:bg-primary/10 flex items-center justify-center transition-all border border-slate-100 dark:border-slate-700">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center gap-6">
                                <div class="w-24 h-24 rounded-[2.5rem] bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-200 dark:text-slate-700 shadow-inner">
                                    <i class="fa-solid fa-plane-slash text-5xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.no_records') }}</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('hr.no_leave_requests') }}</p>
                                </div>
                                <a href="{{ route('admin.hr.leaves.create') }}" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3">
                                    <i class="fa-solid fa-plus"></i> {{ __('hr.submit_leave_request') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $requests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
