@extends('layouts.admin')

@section('page_title', __('hr.create_new_shift'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.create_new_shift') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.define_working_hours') }}</p>
        </div>
        <a href="{{ route('admin.hr.shifts.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_shifts') }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.hr.shifts.store', ['subdomain' => $current_hotel->subdomain]) }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.shift_name') }}</label>
                        <input type="text" name="name" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary @error('name') border-rose-500 @enderror" value="{{ old('name') }}" required placeholder="{{ __('hr.eg_morning_shift') }}">
                        @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.shift_color') }}</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" class="h-10 w-16 p-1 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 cursor-pointer" value="{{ old('color', '#4f46e5') }}">
                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('hr.choose_color_for_shift') }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 dark:border-slate-700 pt-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.branch') }}</label>
                        <select name="branch_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.department_optional') }}</label>
                        <select name="department_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary">
                            <option value="">{{ __('hr.all_departments') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-slate-100 dark:border-slate-700 pt-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.start_time') }}</label>
                        <input type="time" name="start_time" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('start_time') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.end_time') }}</label>
                        <input type="time" name="end_time" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('end_time') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.break_minutes') }}</label>
                        <input type="number" name="break_duration_minutes" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('break_duration_minutes', 60) }}" required>
                    </div>
                </div>

                <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">{{ __('hr.days_of_week') }}</label>
                    <div class="flex flex-wrap gap-4">
                        @php $days = [1 => __('hr.mon'), 2 => __('hr.tue'), 3 => __('hr.wed'), 4 => __('hr.thu'), 5 => __('hr.fri'), 6 => __('hr.sat'), 7 => __('hr.sun')]; @endphp
                        @foreach($days as $val => $label)
                            <label class="relative flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" name="days_of_week[]" value="{{ $val }}" class="peer sr-only" {{ in_array($val, old('days_of_week', [1,2,3,4,5])) ? 'checked' : '' }}>
                                <div class="w-5 h-5 rounded border-2 border-slate-300 dark:border-slate-600 peer-checked:bg-primary peer-checked:border-primary flex items-center justify-center transition">
                                    <i class="fas fa-check text-white text-xs opacity-0 peer-checked:opacity-100"></i>
                                </div>
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('days_of_week') <p class="text-rose-500 text-xs mt-2">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                    <label class="relative flex items-center gap-3 cursor-pointer p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                        <input type="checkbox" name="is_overnight" value="1" class="peer sr-only">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[18px] after:left-[14px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                        <div>
                            <span class="block text-sm font-bold text-slate-800 dark:text-white">{{ __('hr.overnight_shift') }}</span>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ __('hr.overnight_shift_desc') }}</span>
                        </div>
                    </label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> {{ __('hr.create_shift') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
