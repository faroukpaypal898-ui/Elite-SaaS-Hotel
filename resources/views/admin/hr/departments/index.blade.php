@extends('layouts.admin')

@section('title', __('hr.departments'))
@section('page_title', __('hr.departments'))

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.departments') }}</h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm">{{ __('hr.manage_dept_desc') }}</p>
    </div>
    <a href="{{ route('admin.hr.departments.create') }}" class="px-4 py-2 bg-primary hover:bg-primary-hover text-white rounded-lg shadow-lg flex items-center gap-2 transition">
        <i class="fa-solid fa-plus"></i>
        <span>{{ __('hr.add_department') }}</span>
    </a>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
    <!-- Filters -->
    <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
        <form action="{{ route('admin.hr.departments.index') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">{{ __('common.filter') }} {{ __('common.branch') }}</label>
                <select name="branch_id" onchange="this.form.submit()" class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary">
                    <option value="">{{ __('common.all') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <a href="{{ route('admin.hr.departments.index') }}" class="text-xs text-slate-500 hover:text-primary transition underline">{{ __('common.none') }}</a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
            <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">{{ __('common.department') }}</th>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">{{ __('common.branch') }}</th>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">{{ __('hr.employees_count') }}</th>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">{{ __('common.status') }}</th>
                    <th class="px-6 py-4 text-right text-xs font-black uppercase tracking-wider">{{ __('common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                @forelse($departments as $dept)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-sm" style="background-color: {{ $dept->color ?? '#6366f1' }}">
                                <i class="fa-solid {{ $dept->icon ?? 'fa-sitemap' }}"></i>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $dept->name }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400 uppercase tracking-widest">{{ $dept->slug }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-medium border border-slate-200 dark:border-slate-600">
                            <i class="fa-solid fa-code-branch mr-1 text-slate-400"></i>
                            {{ $dept->branch->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $dept->employees_count ?? $dept->employees()->count() }}</div>
                            <div class="text-xs text-slate-400">{{ __('hr.employees_count') }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($dept->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                {{ __('common.active') }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-900/30 dark:text-slate-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500 mr-1.5"></span>
                                {{ __('common.inactive') }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end items-center gap-2">
                            <a href="{{ route('admin.hr.departments.edit', $dept) }}" class="p-2 text-slate-400 hover:text-primary transition bg-slate-50 dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.hr.departments.destroy', $dept) }}" method="POST" onsubmit="return confirm('{{ __('common.delete_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition bg-slate-50 dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-slate-100 dark:bg-slate-900 rounded-full flex items-center justify-center mb-4">
                                <i class="fa-solid fa-sitemap text-2xl text-slate-400"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ __('hr.no_departments') }}</h3>
                            <p class="text-slate-500 dark:text-slate-400 max-w-xs mx-auto">{{ __('hr.no_dept_desc') }}</p>
                            <a href="{{ route('admin.hr.departments.create') }}" class="mt-4 px-4 py-2 bg-primary text-white rounded-lg shadow hover:bg-primary-hover transition">{{ __('hr.add_department') }}</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($departments->hasPages())
    <div class="p-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
        {{ $departments->links() }}
    </div>
    @endif
</div>
@endsection


