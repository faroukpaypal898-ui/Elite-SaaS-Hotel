@extends('layouts.admin')

@section('page_title', __('hr.manual_attendance'))

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.manual_clock') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.record_attendance_desc') }}</p>
        </div>
        <a href="{{ route('admin.hr.attendance.index', ['subdomain' => $current_hotel->subdomain]) }}" class="text-sm font-semibold text-slate-500 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_logs') }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6">
            @if(session('error'))
                <div class="bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-700 text-rose-800 dark:text-rose-300 rounded-xl px-4 py-3 text-sm flex items-center gap-2 mb-6">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.hr.attendance.store', ['subdomain' => $current_hotel->subdomain]) }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.select_employee') }}</label>
                    <select name="employee_profile_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary select2" required>
                        <option value="">{{ __('hr.search_employee') ?? 'Search Employee...' }}</option>
                        @foreach(\App\Models\EmployeeProfile::with('user')->get() as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.action_type') }}</label>
                    <div class="flex rounded-xl overflow-hidden border border-slate-200 dark:border-slate-600 shadow-sm" x-data="{ type: 'in' }">
                        <label class="flex-1 text-center py-3 font-semibold text-sm cursor-pointer transition"
                               :class="type === 'in' ? 'bg-emerald-500 text-white' : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'">
                            <input type="radio" name="type" value="in" x-model="type" class="sr-only">
                            <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i> {{ __('hr.clock_in') }}
                        </label>
                        <label class="flex-1 text-center py-3 font-semibold text-sm cursor-pointer transition border-l border-slate-200 dark:border-slate-600"
                               :class="type === 'out' ? 'bg-rose-500 text-white border-l-0' : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'">
                            <input type="radio" name="type" value="out" x-model="type" class="sr-only">
                            <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> {{ __('hr.clock_out') }}
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('hr.notes_reason') }}</label>
                    <textarea name="notes" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm focus:ring-primary focus:border-primary p-3" rows="3" placeholder="{{ __('hr.explain_manual_entry') }}"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-save"></i> {{ __('hr.submit_log') }}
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
