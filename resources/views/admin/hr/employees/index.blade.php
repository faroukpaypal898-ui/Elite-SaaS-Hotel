@extends('layouts.admin')

@section('title', __('hr.employee_directory'))
@section('page_title', __('hr.employee_directory'))

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('hr.employee_directory') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('hr.employee_directory_desc') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.hr.employees.export', request()->all()) }}" class="group w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:text-primary hover:border-primary transition-all shadow-sm">
                <i class="fa-solid fa-file-export"></i>
            </a>
            <a href="{{ route('admin.hr.employees.create') }}" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3 whitespace-nowrap">
                <i class="fa-solid fa-user-plus"></i> {{ __('hr.hire_employee') }}
            </a>
        </div>
    </div>

    {{-- Filters & Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
        {{-- Filters Bar --}}
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/20">
            <form action="{{ route('admin.hr.employees.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.search') }}</label>
                    <div class="relative group">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('common.search') }}..." 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-900 px-10 py-3.5 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all">
                        <i class="fa-solid fa-magnifying-glass absolute ltr:left-4 rtl:right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs transition-colors group-focus-within:text-primary"></i>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.branch') }}</label>
                    <select name="branch_id" onchange="this.form.submit()" class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-3.5 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                        <option value="">{{ __('common.all') }}</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.department') }}</label>
                    <select name="department_id" onchange="this.form.submit()" class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-3.5 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                        <option value="">{{ __('common.all') }}</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-slate-900 dark:bg-slate-700 hover:bg-black text-white py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition-all shadow-lg active:scale-95">
                        {{ __('common.filter') }}
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.employee') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.job_title') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.branch') }}/{{ __('common.department') }}</th>
                        <th class="px-8 py-6 rtl:text-right ltr:text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.hire_date') }}</th>
                        <th class="px-8 py-6 rtl:text-left ltr:text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($employees as $emp)
                    <tr class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/50 transition-all">
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    @if($emp->profile_photo)
                                        <img src="{{ asset('storage/' . $emp->profile_photo) }}" class="w-14 h-14 rounded-[1.25rem] object-cover shadow-xl shadow-slate-200/50 border-2 border-white dark:border-slate-700">
                                    @else
                                        <div class="w-14 h-14 rounded-[1.25rem] bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-black text-lg shadow-inner border-2 border-white dark:border-slate-700 uppercase">
                                            {{ substr($emp->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-emerald-500 border-2 border-white dark:border-slate-800"></div>
                                </div>
                                <div>
                                    <div class="text-sm font-black text-slate-900 dark:text-white group-hover:text-primary transition-colors">{{ $emp->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ $emp->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="space-y-1.5">
                                <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $emp->user->jobTitle?->name ?? $emp->job_title }}</div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex px-2 py-0.5 rounded-lg bg-primary/10 text-primary text-[9px] font-black uppercase tracking-widest">{{ $emp->employee_code }}</span>
                                    <span class="inline-flex px-2 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-[9px] font-black uppercase tracking-widest">{{ str_replace('_', ' ', $emp->employment_type) }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="space-y-2">
                                <div class="text-[10px] font-black text-slate-900 dark:text-white flex items-center gap-2 uppercase tracking-widest">
                                    <div class="w-5 h-5 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-600 flex items-center justify-center">
                                        <i class="fa-solid fa-code-branch text-[8px]"></i>
                                    </div>
                                    {{ $emp->branch?->name ?? 'No Branch' }}
                                </div>
                                <div class="text-[10px] font-bold text-slate-400 flex items-center gap-2 uppercase tracking-widest">
                                    <div class="w-5 h-5 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-400 flex items-center justify-center">
                                        <i class="fa-solid fa-sitemap text-[8px]"></i>
                                    </div>
                                    {{ $emp->department?->name ?? 'No Department' }}
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-right ltr:text-left">
                            <div class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">{{ $emp->hire_date->format('M d, Y') }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $emp->hire_date->diffForHumans() }}</div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap rtl:text-left ltr:text-right">
                            <div class="flex items-center rtl:justify-start ltr:justify-end gap-2">
                                <a href="{{ route('admin.hr.employees.show', $emp) }}" class="w-10 h-10 rounded-2xl bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-primary hover:bg-primary/10 flex items-center justify-center transition-all border border-slate-100 dark:border-slate-700">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.hr.employees.edit', $emp) }}" class="w-10 h-10 rounded-2xl bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-emerald-500 hover:bg-emerald-50 flex items-center justify-center transition-all border border-slate-100 dark:border-slate-700">
                                    <i class="fa-solid fa-user-pen text-xs"></i>
                                </a>
                                <form action="{{ route('admin.hr.employees.destroy', $emp) }}" method="POST" onsubmit="return confirm('{{ __('common.delete_confirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-all border border-rose-100/50 dark:border-rose-900/30">
                                        <i class="fa-solid fa-user-xmark text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center gap-6">
                                <div class="w-24 h-24 rounded-[2.5rem] bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-200 dark:text-slate-700 shadow-inner">
                                    <i class="fa-solid fa-user-tie text-5xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.no_records') }}</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('hr.no_employees_desc') }}</p>
                                </div>
                                <a href="{{ route('admin.hr.employees.create') }}" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3">
                                    <i class="fa-solid fa-plus"></i> {{ __('hr.hire_employee') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $employees->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
