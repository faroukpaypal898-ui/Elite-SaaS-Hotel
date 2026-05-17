@extends('layouts.admin')

@section('page_title', __('hr.performance_review_details'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.performance_review_details') }}: {{ $review->period_label }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('common.date') }}: {{ $review->review_date?->format('M d, Y') ?? __('common.na') }}</p>
        </div>
        <a href="{{ route('admin.hr.performance.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_reviews') }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Employee Info & Overall Score -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden text-center p-6">
                @if($review->employee)
                    @if($review->employee->profile_photo)
                        <img src="{{ asset('storage/' . $review->employee->profile_photo) }}" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-2 border-slate-200 dark:border-slate-700">
                    @else
                        <div class="w-24 h-24 rounded-2xl bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-3xl font-black mx-auto mb-4 border-2 border-indigo-200 dark:border-indigo-800">
                            {{ substr($review->employee->user->name ?? '?', 0, 1) }}
                        </div>
                    @endif
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ $review->employee->user->name ?? __('common.na') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ $review->employee->job_title }}</p>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">{{ $review->employee->department->name ?? __('common.na') }}</p>
                @else
                    <div class="w-24 h-24 rounded-2xl bg-slate-100 dark:bg-slate-900 text-slate-400 flex items-center justify-center text-3xl font-black mx-auto mb-4 border-2 border-slate-200 dark:border-slate-800">
                        ?
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ __('common.unknown_employee') ?? 'Unknown Employee' }}</h3>
                @endif
                
                <hr class="my-6 border-slate-100 dark:border-slate-700">
                
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">{{ __('hr.overall_score') }}</p>
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full border-4 {{ $review->overall_score >= 8 ? 'border-emerald-500 text-emerald-500' : ($review->overall_score >= 5 ? 'border-amber-500 text-amber-500' : 'border-rose-500 text-rose-500') }}">
                        <span class="text-2xl font-black">{{ number_format($review->overall_score, 1) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-700">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('hr.reviewed_by') }}</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $review->reviewer->name ?? __('common.system') }}</p>
            </div>
        </div>

        <!-- Right: Metrics & Feedback -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Metrics -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-chart-bar text-primary"></i> {{ __('hr.score_breakdown') }}
                    </h6>
                </div>
                <div class="p-6 space-y-5">
                    @php
                        $metrics = [
                            ['label' => __('hr.punctuality_attendance'), 'score' => $review->punctuality_score, 'color' => 'bg-sky-500'],
                            ['label' => __('hr.productivity_quality'), 'score' => $review->productivity_score, 'color' => 'bg-emerald-500'],
                            ['label' => __('hr.teamwork_communication'), 'score' => $review->teamwork_score, 'color' => 'bg-indigo-500'],
                            ['label' => __('hr.attitude_initiative'), 'score' => $review->attitude_score, 'color' => 'bg-amber-500']
                        ];
                    @endphp

                    @foreach($metrics as $metric)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-bold text-slate-700 dark:text-slate-300">{{ $metric['label'] }}</span>
                                <span class="font-black text-slate-800 dark:text-white">{{ $metric['score'] }} / 10</span>
                            </div>
                            <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2.5">
                                <div class="{{ $metric['color'] }} h-2.5 rounded-full" style="width: {{ ($metric['score'] / 10) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Feedback -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-comments text-sky-500"></i> {{ __('hr.qualitative_feedback') }}
                    </h6>
                </div>
                <div class="p-6 space-y-6">
                    <div class="bg-emerald-50/50 dark:bg-emerald-900/10 border border-emerald-100 dark:border-emerald-900/30 p-4 rounded-xl">
                        <h4 class="text-xs font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest mb-2"><i class="fas fa-thumbs-up mr-1"></i> {{ __('hr.strengths_achievements') }}</h4>
                        <p class="text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $review->strengths ?? __('hr.no_notes') }}</p>
                    </div>

                    <div class="bg-rose-50/50 dark:bg-rose-900/10 border border-rose-100 dark:border-rose-900/30 p-4 rounded-xl">
                        <h4 class="text-xs font-black text-rose-600 dark:text-rose-400 uppercase tracking-widest mb-2"><i class="fas fa-arrow-trend-up mr-1"></i> {{ __('hr.areas_for_improvement') }}</h4>
                        <p class="text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $review->improvements ?? __('hr.no_notes') }}</p>
                    </div>

                    <div class="bg-sky-50/50 dark:bg-sky-900/10 border border-sky-100 dark:border-sky-900/30 p-4 rounded-xl">
                        <h4 class="text-xs font-black text-sky-600 dark:text-sky-400 uppercase tracking-widest mb-2"><i class="fas fa-bullseye mr-1"></i> {{ __('hr.goals_next_period') }}</h4>
                        <p class="text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $review->goals_next_period ?? __('hr.no_notes') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
