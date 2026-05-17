@extends('layouts.admin')

@section('page_title', __('hr.performance_management'))

@section('content')
<div class="p-6 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.performance_management') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.performance_management_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.performance.create', ['subdomain' => $current_hotel->subdomain]) }}" class="flex items-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2.5 rounded-xl font-semibold text-sm transition shadow">
            <i class="fas fa-plus"></i> {{ __('hr.new_review') }}
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/20">
            <h6 class="font-bold text-slate-700 dark:text-slate-200">{{ __('hr.all_reviews') }}</h6>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <tr>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.employee') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.period') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 w-1/4">{{ __('hr.score') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('hr.reviewer') }}</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.date') }}</th>
                        <th class="text-center px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($review->employee->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800 dark:text-white">{{ $review->employee->user->name ?? __('common.unknown') }}</div>
                                        <div class="text-xs text-slate-400">{{ $review->employee->department->name ?? __('common.na') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                <span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-medium border border-slate-200 dark:border-slate-600">
                                    {{ $review->period_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-slate-800 dark:text-white w-8">{{ number_format($review->overall_score, 1) }}</span>
                                    <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2">
                                        @php
                                            $scoreColor = $review->overall_score >= 8 ? 'bg-emerald-500' : ($review->overall_score >= 5 ? 'bg-amber-500' : 'bg-rose-500');
                                        @endphp
                                        <div class="{{ $scoreColor }} h-2 rounded-full" style="width: {{ $review->overall_score * 10 }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-user-tie text-slate-400"></i>
                                    {{ $review->reviewer->name }}
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $review->review_date?->format('M d, Y') ?? __('common.na') }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.hr.performance.show', ['subdomain' => $current_hotel->subdomain, 'performance' => $review->id]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 dark:bg-slate-700 hover:bg-primary hover:text-white text-slate-600 dark:text-slate-300 rounded-lg transition text-xs font-medium">
                                    <i class="fas fa-eye"></i> {{ __('common.details') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                <i class="fas fa-medal text-4xl mb-3 block opacity-50"></i>
                                <p>{{ __('hr.no_performance_reviews') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
        <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-700">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
