@extends('layouts.admin')

@section('title', __('hr.employee_profile') . ' - ' . $employee->user->name)
@section('page_title', __('hr.employee_profile'))

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
    <div class="flex items-center gap-6">
        <a href="{{ route('admin.hr.employees.index') }}" class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:text-primary transition-all shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ $employee->user->name }}</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ __('hr.managing_staff_profile') }}</p>
        </div>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.hr.employees.edit', $employee) }}" class="px-6 py-4 bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-sm flex items-center gap-3 hover:border-primary hover:text-primary">
            <i class="fa-solid fa-user-pen"></i> {{ __('hr.update_profile') }}
        </a>
        <button onclick="window.print()" class="bg-slate-900 dark:bg-slate-700 hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl flex items-center gap-3">
            <i class="fa-solid fa-print"></i> {{ __('hr.print_id_card') }}
        </button>
    </div>
</div>

<div class="flex flex-col lg:flex-row gap-8">
    {{-- Left: Identity & Badge --}}
    <div class="w-full lg:w-96 space-y-8">
        {{-- Profile Card --}}
        <div class="bg-white dark:bg-slate-800 rounded-[3rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden text-center">
            <div class="h-32 bg-primary relative">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="absolute -bottom-16 left-1/2 -translate-x-1/2">
                    @if($employee->profile_photo)
                        <img src="{{ asset('storage/' . $employee->profile_photo) }}" class="w-32 h-32 rounded-[2.5rem] object-cover border-8 border-white dark:border-slate-800 shadow-2xl">
                    @else
                        <div class="w-32 h-32 rounded-[2.5rem] bg-indigo-50 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-4xl font-black border-8 border-white dark:border-slate-800 shadow-2xl uppercase">
                            {{ substr($employee->user->name, 0, 1) }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="pt-20 pb-10 px-10">
                <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ $employee->user->name }}</h3>
                <p class="text-primary font-black text-xs uppercase tracking-[0.2em] mt-2">{{ $employee->user->jobTitle?->name ?? $employee->job_title }}</p>
                
                <div class="mt-6 flex justify-center">
                    <span class="inline-flex px-4 py-1.5 rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest border border-emerald-100 dark:border-emerald-800/50">
                        {{ __('hr.active_member') }}
                    </span>
                </div>

                <div class="mt-10 space-y-4 pt-10 border-t border-slate-50 dark:border-slate-700">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('hr.employee_code') }}</span>
                        <span class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tighter">{{ $employee->employee_code }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.branch') }}</span>
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ $employee->branch->name }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.department') }}</span>
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ $employee->department->name }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Digital Badge --}}
        <div class="bg-slate-900 rounded-[3rem] shadow-2xl overflow-hidden relative group">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/30 to-transparent opacity-50"></div>
            <div class="p-10 relative">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.4em] text-white/40 mb-1">{{ __('hr.digital_access_key') }}</p>
                        <h4 class="text-sm font-black text-white tracking-widest uppercase">{{ __('hr.hotel_erp_secure') }}</h4>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-primary text-xl shadow-inner">
                        <i class="fa-solid fa-bolt-lightning animate-pulse"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2.5rem] mb-8 flex justify-center shadow-2xl rotate-3 group-hover:rotate-0 transition-transform duration-500">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $employee->qr_token }}" alt="Staff QR" class="w-40 h-40">
                </div>

                <div class="text-center">
                    <p class="text-white/40 text-[9px] uppercase font-black tracking-[0.3em] mb-3">{{ __('hr.scan_for_attendance') }}</p>
                    <div class="py-3 px-6 bg-white/5 rounded-2xl border border-white/10 inline-block backdrop-blur-sm">
                        <span class="text-primary text-[10px] font-mono tracking-[0.3em] font-black">{{ substr($employee->qr_token, 0, 16) }}...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Content & Tabs --}}
    <div class="flex-1 space-y-8">
        {{-- Quick Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 flex items-center gap-6">
                <div class="w-16 h-16 rounded-[1.25rem] bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl shadow-inner shadow-indigo-100">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">{{ __('nav.attendance') }}</p>
                    <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">98.5%</h4>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 flex items-center gap-6">
                <div class="w-16 h-16 rounded-[1.25rem] bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl shadow-inner shadow-amber-100">
                    <i class="fa-solid fa-umbrella-beach"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">{{ __('hr.leaves_bal') }}</p>
                    <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">14 <span class="text-xs font-bold text-slate-400">{{ __('common.days') }}</span></h4>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 flex items-center gap-6">
                <div class="w-16 h-16 rounded-[1.25rem] bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl shadow-inner shadow-emerald-100">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest">{{ __('nav.performance') }}</p>
                    <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">4.8 <span class="text-xs font-bold text-slate-400">/ 5</span></h4>
                </div>
            </div>
        </div>

        {{-- Tabs Container --}}
        <div x-data="{ tab: 'general' }" class="bg-white dark:bg-slate-800 rounded-[3rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden min-h-[500px]">
            {{-- Tabs Navigation --}}
            <div class="flex p-3 bg-slate-50 dark:bg-slate-900/30 gap-2 border-b border-slate-50 dark:border-slate-700">
                <button @click="tab = 'general'" :class="tab === 'general' ? 'bg-white dark:bg-slate-800 text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-white/50'" 
                        class="flex-1 py-4 text-[10px] font-black uppercase tracking-[0.2em] rounded-[1.5rem] transition-all flex items-center justify-center gap-3">
                    <i class="fa-solid fa-user-tie text-[8px]"></i> {{ __('common.general_info') }}
                </button>
                <button @click="tab = 'finance'" :class="tab === 'finance' ? 'bg-white dark:bg-slate-800 text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-white/50'" 
                        class="flex-1 py-4 text-[10px] font-black uppercase tracking-[0.2em] rounded-[1.5rem] transition-all flex items-center justify-center gap-3">
                    <i class="fa-solid fa-wallet text-[8px]"></i> {{ __('hr.finance_payroll') }}
                </button>
                <button @click="tab = 'attendance'" :class="tab === 'attendance' ? 'bg-white dark:bg-slate-800 text-primary shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-white/50'" 
                        class="flex-1 py-4 text-[10px] font-black uppercase tracking-[0.2em] rounded-[1.5rem] transition-all flex items-center justify-center gap-3">
                    <i class="fa-solid fa-clock-rotate-left text-[8px]"></i> {{ __('hr.attendance_log') }}
                </button>
            </div>

            <div class="p-10">
                {{-- General Info --}}
                <div x-show="tab === 'general'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-6">
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 pb-2 border-b border-slate-50 dark:border-slate-700">{{ __('hr.contact_details') }}</h4>
                            <div class="space-y-6">
                                <div class="flex items-center gap-5 group">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-400 group-hover:bg-primary group-hover:text-white transition-all shadow-inner"><i class="fa-solid fa-envelope"></i></div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.email') }}</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $employee->user->email }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-5 group">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-400 group-hover:bg-primary group-hover:text-white transition-all shadow-inner"><i class="fa-solid fa-id-card"></i></div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hr.national_id') }}</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $employee->national_id }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-5 group">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-400 group-hover:bg-primary group-hover:text-white transition-all shadow-inner"><i class="fa-solid fa-calendar-day"></i></div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('hr.hired_on') }}</p>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-tighter">{{ $employee->hire_date->format('M d, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 pb-2 border-b border-slate-50 dark:border-slate-700">{{ __('hr.emergency_contact') }}</h4>
                            <div class="p-8 bg-rose-50/50 dark:bg-rose-900/10 border-2 border-dashed border-rose-100 dark:border-rose-900/30 rounded-[2.5rem] space-y-4">
                                <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center shadow-lg shadow-rose-200">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <p class="text-xl font-black text-rose-900 dark:text-rose-400">{{ $employee->emergency_contact_name }}</p>
                                    <p class="text-rose-600 font-bold mt-1 tracking-widest uppercase">{{ $employee->emergency_contact_phone }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($employee->bio)
                    <div class="pt-10 border-t border-slate-50 dark:border-slate-700">
                        <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4">{{ __('hr.professional_bio') }}</h4>
                        <div class="p-8 bg-slate-50 dark:bg-slate-900/50 rounded-[2rem] text-sm text-slate-600 dark:text-slate-400 leading-loose italic">
                            "{{ $employee->bio }}"
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Finance Tab --}}
                <div x-show="tab === 'finance'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                    <div class="p-10 bg-primary/5 rounded-[2.5rem] border-2 border-dashed border-primary/20 flex flex-col md:flex-row justify-between items-center gap-6">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-primary/70 mb-2">{{ __('hr.base_salary') }}</p>
                            <h4 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter">{{ number_format($employee->base_salary, 2) }} <span class="text-sm font-black text-primary uppercase tracking-widest">{{ $employee->salary_currency }}</span></h4>
                        </div>
                        <div class="text-center md:text-right">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-2">{{ __('hr.pay_cycle') }}</p>
                            <span class="inline-flex px-6 py-2 rounded-2xl bg-slate-900 dark:bg-slate-700 text-white text-[10px] font-black uppercase tracking-widest">{{ $employee->salary_cycle }}</span>
                        </div>
                    </div>
                    
                    <div class="space-y-8">
                        <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 pb-2 border-b border-slate-50 dark:border-slate-700">{{ __('hr.bank_details') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="p-8 bg-white dark:bg-slate-900 border-2 border-slate-50 dark:border-slate-700 rounded-[2rem] shadow-sm flex items-center gap-6">
                                <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-2xl text-slate-300 shadow-inner"><i class="fa-solid fa-building-columns"></i></div>
                                <div>
                                    <p class="text-[9px] text-slate-400 uppercase font-black mb-1">{{ __('hr.bank_name') }}</p>
                                    <p class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest">{{ $employee->bank_account_details['bank'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="p-8 bg-white dark:bg-slate-900 border-2 border-slate-50 dark:border-slate-700 rounded-[2rem] shadow-sm flex items-center gap-6">
                                <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-2xl text-slate-300 shadow-inner"><i class="fa-solid fa-hashtag"></i></div>
                                <div>
                                    <p class="text-[9px] text-slate-400 uppercase font-black mb-1">{{ __('hr.iban') }}</p>
                                    <p class="text-sm font-mono font-black text-slate-900 dark:text-white tracking-widest">{{ $employee->bank_account_details['iban'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Attendance --}}
                <div x-show="tab === 'attendance'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex flex-col items-center py-20 text-center gap-8">
                        <div class="w-32 h-32 bg-slate-50 dark:bg-slate-900 rounded-[3rem] flex items-center justify-center shadow-inner">
                            <i class="fa-solid fa-clock-rotate-left text-5xl text-slate-200"></i>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.no_records') }}</h3>
                            <p class="text-slate-400 text-sm font-medium max-w-sm">{{ __('hr.attendance_tracking_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
