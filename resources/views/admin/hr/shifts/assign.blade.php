@extends('layouts.admin')

@section('page_title', __('hr.assign_shift'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.assign_shift') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.assign_shift_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.shifts.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_shifts') }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.hr.shifts.assign.process', ['subdomain' => $current_hotel->subdomain]) }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.employee') }}</label>
                    <select name="employee_profile_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary select2" required>
                        <option value="">{{ __('hr.select_employee') }}</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.shift') }}</label>
                    <select name="shift_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" required>
                        <option value="">{{ __('hr.select_shift') }}</option>
                        @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}">{{ $shift->name }} ({{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.effective_from') }}</label>
                        <input type="date" name="effective_from" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.effective_to_optional') }}</label>
                        <input type="date" name="effective_to" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary">
                    </div>
                </div>

                <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                    <label class="relative flex items-center gap-3 cursor-pointer p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition mb-4">
                        <input type="checkbox" name="is_override" id="is_override" value="1" class="peer sr-only">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[18px] after:left-[14px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-amber-500"></div>
                        <div>
                            <span class="block text-sm font-bold text-slate-800 dark:text-white">{{ __('hr.temporary_override') }}</span>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ __('hr.temporary_override_desc') }}</span>
                        </div>
                    </label>

                    <div id="reason_div" style="display:none" class="mt-4">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.override_reason') }}</label>
                        <input type="text" name="override_reason" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-amber-500 focus:border-amber-500" placeholder="{{ __('hr.eg_sick_leave_cover') }}">
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                        <i class="fas fa-calendar-check"></i> {{ __('hr.assign_shift') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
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
        
        $('#is_override').change(function() {
            if($(this).is(':checked')) {
                $('#reason_div').slideDown(200);
            } else {
                $('#reason_div').slideUp(200);
            }
        });
    });
</script>
@endpush
