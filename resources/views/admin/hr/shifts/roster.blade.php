@extends('layouts.admin')

@section('page_title', __('hr.shift_roster') ?? 'Shift Roster')

@section('content')
<div class="p-6 space-y-6 w-full">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.shift_roster') ?? 'Shift Roster' }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.shift_roster_desc') ?? 'View employees assigned to shifts for a specific day.' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.hr.shifts.assign', ['subdomain' => request()->route('subdomain')]) }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 transition flex items-center gap-2">
                <i class="fa-solid fa-exchange-alt"></i> {{ __('hr.transfer_employee') ?? 'Transfer Employee' }}
            </a>
            <a href="{{ route('admin.hr.shifts.index', ['subdomain' => request()->route('subdomain')]) }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> {{ __('hr.back_to_shifts') ?? 'Back to Shifts' }}
            </a>
        </div>
    </div>

    <!-- Date Filter Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.roster_for') ?? 'Roster for' }}: <span class="text-indigo-600 dark:text-indigo-400 ml-2">{{ $date->format('l, j M Y') }}</span></h3>
        </div>
        <form action="{{ route('admin.hr.shifts.roster', ['subdomain' => request()->route('subdomain')]) }}" method="GET" class="flex items-center gap-3">
            <input type="date" name="date" class="rounded-xl border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 py-2.5 px-4 shadow-sm" value="{{ $date->toDateString() }}">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 dark:bg-indigo-600 dark:hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow transition">
                {{ __('hr.date_filter') ?? 'Filter' }}
            </button>
        </form>
    </div>

    <!-- Shifts Grid -->
    <div class="grid grid-cols-1 gap-6">
        @foreach($roster as $shiftId => $data)
            @php 
                $shift = $data['shift'];
                $employees = $data['employees'];
                $shiftColor = $shift->color ?? '#4f46e5';
            @endphp
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="border-b border-slate-100 dark:border-slate-700 px-6 py-4 flex items-center justify-between" style="border-left: 4px solid {{ $shiftColor }};">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">{{ $shift->name }}</h2>
                        <div class="flex items-center gap-4 mt-1 text-sm text-slate-500 dark:text-slate-400">
                            <span><i class="fa-regular fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($shift->start_time)->format('H:i - {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</span>
                            @if($shift->department)
                                <span><i class="fa-solid fa-building mr-1"></i> {{ $shift->department->name }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-1 rounded-full text-xs font-bold">
                        {{ $employees->count() }} <i class="fa-solid fa-users ml-1"></i>
                    </div>
                </div>
                
                <div class="p-6">
                    @if($employees->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach($employees as $emp)
                                <div class="flex items-center gap-4 p-3 rounded-xl border border-slate-100 dark:border-slate-700/50 hover:border-slate-200 dark:hover:border-slate-600 transition group">
                                    <img src="{{ $emp->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($emp->user->name) }}" class="w-10 h-10 rounded-full object-cover">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ $emp->user->name }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $emp->department->name ?? __('hr.no_dept') }}</p>
                                    </div>
                                    <a href="{{ route('admin.hr.shifts.assign', ['subdomain' => request()->route('subdomain'), 'employee_id' => $emp->id]) }}" class="opacity-0 group-hover:opacity-100 transition text-slate-400 hover:text-indigo-600" title="{{ __('hr.transfer_employee') ?? 'Transfer' }}">
                                        <i class="fa-solid fa-exchange-alt"></i>
                                    </a>
                                </div>
                            @endforeach') }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-bed text-2xl text-slate-300 dark:text-slate-600"></i>
                            </div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('hr.no_employees_in_shift') ?? 'No employees assigned to this shift today.' }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
