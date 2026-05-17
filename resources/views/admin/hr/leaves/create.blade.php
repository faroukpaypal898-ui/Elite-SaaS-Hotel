@extends('layouts.admin')

@section('page_title', __('hr.new_leave_request'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.new_leave_request') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.submit_leave_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.leaves.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_requests') }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6">
            @if(session('error'))
                <div class="bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-700 text-rose-800 dark:text-rose-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2 mb-6">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.hr.leaves.store', ['subdomain' => $current_hotel->subdomain]) }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.employee') }}</label>
                    <select name="employee_profile_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary select2" required>
                        <option value="">{{ __('hr.select_employee') ?? 'Select Employee...' }}</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_profile_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->user->name }} ({{ $emp->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.leave_type') ?? 'Leave Type' }}</label>
                    <select name="type" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" required>
                        <option value="annual">{{ __('hr.annual') }}</option>
                        <option value="sick">{{ __('hr.sick') }}</option>
                        <option value="emergency">{{ __('hr.emergency_leave') }}</option>
                        <option value="unpaid">{{ __('hr.unpaid') }}</option>
                        <option value="maternity">{{ __('hr.maternity') }}</option>
                        <option value="paternity">{{ __('hr.paternity_leave') }}</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.from_date') }}</label>
                        <input type="date" name="from_date" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('from_date', date('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.to_date') }}</label>
                        <input type="date" name="to_date" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary" value="{{ old('to_date', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.reason_optional') }}</label>
                    <textarea name="reason" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary p-3" rows="3">{{ old('reason') }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> {{ __('hr.submit_log') }}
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
    });
</script>
@endpush
