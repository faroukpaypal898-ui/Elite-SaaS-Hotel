@extends('layouts.admin')

@section('page_title', __('hr.new_performance_review'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.new_performance_review') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.performance_create_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.performance.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_reviews') }}
        </a>
    </div>

    <form action="{{ route('admin.hr.performance.store', ['subdomain' => $current_hotel->subdomain]) }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-user-check text-primary"></i> {{ __('hr.basic_details') }}
                </h6>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.employee') }} <span class="text-rose-500">*</span></label>
                        <select name="employee_profile_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary select2" required>
                            <option value="">{{ __('hr.select_employee') }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_profile_id') == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->user->name }} ({{ $emp->employee_code }}) - {{ $emp->department->name ?? __('hr.no_dept') }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_profile_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.review_period') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="period_label" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('period_label') }}" placeholder="{{ __('hr.period_placeholder') }}" required>
                        @error('period_label') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.review_date') }} <span class="text-rose-500">*</span></label>
                        <input type="date" name="review_date" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('review_date', date('Y-m-d')) }}" required>
                        @error('review_date') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-star-half-stroke text-amber-500"></i> {{ __('hr.metric_scores') }}
                </h6>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div x-data="{ score: {{ old('punctuality_score', 5) }} }">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.punctuality_attendance') }} <span class="text-rose-500">*</span></label>
                            <span class="px-2 py-1 bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 font-black rounded text-xs" x-text="score + '/10'"></span>
                        </div>
                        <input type="range" name="punctuality_score" min="1" max="10" x-model="score" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer dark:bg-slate-700 accent-amber-500" required>
                    </div>

                    <div x-data="{ score: {{ old('productivity_score', 5) }} }">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.productivity_quality') }} <span class="text-rose-500">*</span></label>
                            <span class="px-2 py-1 bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 font-black rounded text-xs" x-text="score + '/10'"></span>
                        </div>
                        <input type="range" name="productivity_score" min="1" max="10" x-model="score" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer dark:bg-slate-700 accent-amber-500" required>
                    </div>

                    <div x-data="{ score: {{ old('teamwork_score', 5) }} }">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.teamwork_communication') }} <span class="text-rose-500">*</span></label>
                            <span class="px-2 py-1 bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 font-black rounded text-xs" x-text="score + '/10'"></span>
                        </div>
                        <input type="range" name="teamwork_score" min="1" max="10" x-model="score" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer dark:bg-slate-700 accent-amber-500" required>
                    </div>

                    <div x-data="{ score: {{ old('attitude_score', 5) }} }">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.attitude_initiative') }} <span class="text-rose-500">*</span></label>
                            <span class="px-2 py-1 bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 font-black rounded text-xs" x-text="score + '/10'"></span>
                        </div>
                        <input type="range" name="attitude_score" min="1" max="10" x-model="score" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer dark:bg-slate-700 accent-amber-500" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                <h6 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-comment-dots text-sky-500"></i> {{ __('hr.qualitative_feedback') }}
                </h6>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-emerald-600 dark:text-emerald-400 mb-2">{{ __('hr.strengths_achievements') }}</label>
                        <textarea name="strengths" class="w-full rounded-xl border-emerald-200 dark:border-emerald-900/50 dark:bg-emerald-900/10 dark:text-white text-sm focus:ring-emerald-500 focus:border-emerald-500 p-3" rows="3" placeholder="{{ __('hr.strengths_placeholder') }}">{{ old('strengths') }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-rose-600 dark:text-rose-400 mb-2">{{ __('hr.areas_for_improvement') }}</label>
                        <textarea name="improvements" class="w-full rounded-xl border-rose-200 dark:border-rose-900/50 dark:bg-rose-900/10 dark:text-white text-sm focus:ring-rose-500 focus:border-rose-500 p-3" rows="3" placeholder="{{ __('hr.improvements_placeholder') }}">{{ old('improvements') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-sky-600 dark:text-sky-400 mb-2">{{ __('hr.goals_next_period') }}</label>
                        <textarea name="goals_next_period" class="w-full rounded-xl border-sky-200 dark:border-sky-900/50 dark:bg-sky-900/10 dark:text-white text-sm focus:ring-sky-500 focus:border-sky-500 p-3" rows="3" placeholder="{{ __('hr.goals_placeholder') }}">{{ old('goals_next_period') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="p-5 bg-slate-50/50 dark:bg-slate-900/20 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> {{ __('hr.submit_review') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: "classic"
        });
    });
</script>
@endpush
