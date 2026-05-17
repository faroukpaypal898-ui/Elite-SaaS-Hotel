@extends('layouts.admin')

@section('title', __('hr.hr_dashboard'))
@section('page_title', __('hr.hr_dashboard'))

@section('content')
<div class="space-y-6">

    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-violet-600 via-indigo-600 to-blue-700 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-64 opacity-10 flex items-center justify-end pr-8 pointer-events-none">
            <i class="fa-solid fa-people-group text-[9rem]"></i>
        </div>
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-violet-200 text-xs font-bold uppercase tracking-widest mb-1">{{ __('hr.hr_management') }}</p>
                <h1 class="text-2xl font-black mb-0.5">{{ __('frontend.welcome_back') ?? 'Welcome back' }}, {{ auth()->user()->name }}!</h1>
                <p class="text-violet-100 text-sm opacity-90">{{ now()->format('l, d M Y') }} — {{ __('hr.hr_analytics_desc') ?? 'Workforce overview for today' }}</p>
            </div>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('admin.hr.employees.create') }}"
                   class="px-4 py-2 bg-white/20 hover:bg-white/30 border border-white/30 rounded-xl text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> {{ __('hr.hire_employee') }}
                </a>
                <a href="{{ route('admin.hr.leaves.index') }}"
                   class="px-4 py-2 bg-white/20 hover:bg-white/30 border border-white/30 rounded-xl text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-plane-departure"></i> {{ __('hr.leaves') }}
                    @if($pendingLeaves > 0)
                        <span class="bg-rose-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ $pendingLeaves }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Row 1: 4 cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('hr.total_employees') }}</span>
                <div class="w-9 h-9 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-users text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $totalEmployees }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ __('hr.active_member') }}s</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('hr.present_today') }}</span>
                <div class="w-9 h-9 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $presentToday }}</p>
            @php $rate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0; @endphp
            <p class="text-xs text-slate-400 mt-1">{{ $rate }}% {{ __('hr.attendance') }} {{ __('hr.rating') }}</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('hr.absent_today') ?? 'Absent Today' }}</span>
                <div class="w-9 h-9 bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-circle-xmark text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $absentToday }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ __('hr.absence') }}s</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('hr.leaves') }}</span>
                <div class="w-9 h-9 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-plane-departure text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800 dark:text-white">{{ $pendingLeaves }}</p>
            <p class="text-xs {{ $pendingLeaves > 0 ? 'text-amber-500 font-semibold' : 'text-slate-400' }} mt-1">
                {{ $pendingLeaves > 0 ? __('hr.pending_approval') : __('hr.all_caught_up') ?? 'All caught up' }}
            </p>
        </div>
    </div>

    {{-- KPI Row 2: Payroll + Avg Performance + Departments count --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-14 h-14 bg-cyan-100 dark:bg-cyan-900/30 text-cyan-600 dark:text-cyan-400 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-money-bill-wave text-2xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">{{ __('hr.payroll_current_month') }}</p>
                <p class="text-2xl font-black text-slate-800 dark:text-white">
                    {{ $payrollMonth > 0 ? number_format($payrollMonth, 0) : '—' }}
                    @if($payrollMonth > 0)<span class="text-sm font-normal text-slate-400">{{ $current_hotel->currency ?? 'AED' }}</span>@endif
                </p>
                <p class="text-xs text-slate-400">{{ now()->format('F Y') }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-star text-2xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">{{ __('hr.avg_performance') }}</p>
                <p class="text-2xl font-black text-slate-800 dark:text-white">
                    {{ $avgPerformance > 0 ? $avgPerformance . ' / 5' : '—' }}
                </p>
                <p class="text-xs text-slate-400">{{ __('hr.performance_reviews') }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-14 h-14 bg-violet-100 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-building-user text-2xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">{{ __('hr.active_departments') ?? 'Active Departments' }}</p>
                <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $deptHeadcounts->count() }}</p>
                <p class="text-xs text-slate-400">{{ __('hr.with_active_employees') ?? 'With active employees' }}</p>
            </div>
        </div>
    </div>

    {{-- Charts + Dept Breakdown --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- Attendance Chart --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-chart-bar text-indigo-500"></i> {{ __('hr.attendance_trend') }}
                </h3>
                <a href="{{ route('admin.hr.attendance.index') }}" class="text-xs text-indigo-500 hover:underline">{{ __('common.view_all') ?? 'View All' }} →</a>
            </div>
            <canvas id="attendanceChart" height="180"></canvas>
        </div>

        {{-- Department Headcount Bars --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-building-user text-violet-500"></i> {{ __('hr.headcount') }}
                </h3>
                <a href="{{ route('admin.hr.departments.index') }}" class="text-xs text-indigo-500 hover:underline">{{ __('common.manage') ?? 'Manage' }} →</a>
            </div>
            @php $maxCount = $deptHeadcounts->max('headcount') ?: 1; @endphp
            @forelse($deptHeadcounts as $dept)
            <div class="mb-3">
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-slate-600 dark:text-slate-300 font-medium truncate max-w-[70%]">{{ $dept->dept_name }}</span>
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $dept->headcount }}</span>
                </div>
                <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2">
                    <div class="h-2 rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all"
                         style="width: {{ round(($dept->headcount / $maxCount) * 100) }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-10">{{ __('hr.no_departments</p>
            @endforelse') }}
        </div>
    </div>

    {{-- Recent Hires + Expiring Contracts + Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Hires --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-emerald-500"></i> {{ __('hr.recent_hires') ?? 'Recent Hires' }}
                </h3>
                <a href="{{ route('admin.hr.employees.index') }}" class="text-xs text-indigo-500 hover:underline">{{ __('common.view_all') ?? 'View All' }} →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentHires as $hire)
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center text-white text-xs font-black flex-shrink-0">
                        {{ strtoupper(substr($hire->user->name ?? '?', 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $hire->user->name ?? '—' }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $hire->job_title ?? __('hr.no_title') ?? 'No title' }} · {{ $hire->department->name ?? '—' }}</p>
                    </div>
                    <span class="text-xs text-slate-400 flex-shrink-0">{{ \Carbon\Carbon::parse($hire->hire_date)->format('d M</span>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400">
                    <i class="fa-solid fa-user-plus text-2xl mb-2 block"></i>
                    <p class="text-sm">{{ __('hr.no_recent_hires') ?? 'No recent hires.' }}</p>
                </div>
                @endforelse') }}
            </div>
        </div>

        {{-- Expiring Contracts --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-file-circle-exclamation text-rose-500"></i>
                {{ __('hr.expiring_contracts') ?? 'Expiring Contracts' }}
                <span class="text-xs text-slate-400 font-normal">({{ __('hr.next_30_days') ?? 'next 30 days' }})</span>
            </h3>
            <div class="space-y-3">
                @forelse($expiringContracts as $contract)
                <div class="p-3 bg-rose-50 dark:bg-rose-900/10 rounded-lg border border-rose-100 dark:border-rose-800/30">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-sm mt-0.5"></i>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $contract->user->name ?? '—' }}</p>
                            <p class="text-xs text-slate-400">{{ $contract->job_title ?? '—' }}</p>
                            <p class="text-xs font-bold text-rose-600 mt-1">
                                {{ __('hr.expires') ?? 'Expires' }}: {{ \Carbon\Carbon::parse($contract->contract_end_date)->format('d M Y
                            </p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400">
                    <i class="fa-solid fa-circle-check text-3xl text-emerald-400 mb-2 block"></i>
                    <p class="text-sm">{{ __('hr.no_expiring_contracts') ?? 'No contracts expiring soon.' }}</p>
                </div>
                @endforelse') }}
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-bolt text-amber-500"></i> {{ __('admin.quick_actions') ?? 'Quick Actions' }}
            </h3>
            <div class="space-y-1.5">
                @foreach([
                    ['route' => 'admin.hr.employees.create',   'icon' => 'fa-user-plus',           'color' => 'text-indigo-500', 'bg' => 'hover:bg-indigo-50 dark:hover:bg-indigo-900/20', 'label' => __('hr.hire_employee')],
                    ['route' => 'admin.hr.leaves.index',       'icon' => 'fa-plane-departure',      'color' => 'text-amber-500',  'bg' => 'hover:bg-amber-50 dark:hover:bg-amber-900/20',  'label' => __('hr.leaves')],
                    ['route' => 'admin.hr.attendance.index',   'icon' => 'fa-fingerprint',          'color' => 'text-emerald-500','bg' => 'hover:bg-emerald-50 dark:hover:bg-emerald-900/20','label' => __('hr.attendance_logs')],
                    ['route' => 'admin.hr.shifts.index',       'icon' => 'fa-calendar-days',        'color' => 'text-violet-500', 'bg' => 'hover:bg-violet-50 dark:hover:bg-violet-900/20', 'label' => __('hr.shifts')],
                    ['route' => 'admin.hr.payroll.index',      'icon' => 'fa-money-check-dollar',   'color' => 'text-cyan-500',   'bg' => 'hover:bg-cyan-50 dark:hover:bg-cyan-900/20',    'label' => __('hr.payroll')],
                    ['route' => 'admin.hr.performance.index',  'icon' => 'fa-star-half-stroke',     'color' => 'text-purple-500', 'bg' => 'hover:bg-purple-50 dark:hover:bg-purple-900/20','label' => __('hr.performance_reviews')],
                    ['route' => 'admin.hr.reports.dashboard',  'icon' => 'fa-chart-pie',            'color' => 'text-rose-500',   'bg' => 'hover:bg-rose-50 dark:hover:bg-rose-900/20',    'label' => __('hr.hr_analytics')],
                ] as $action)
                <a href="{{ route($action['route']) }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/50 {{ $action['bg'] }} transition group">
                    <i class="fa-solid {{ $action['icon'] }} w-5 text-center {{ $action['color'] }}"></i>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $action['label'] }}</span>
                    @if($action['route'] === 'admin.hr.leaves.index' && $pendingLeaves > 0)
                        <span class="ml-auto bg-rose-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ $pendingLeaves }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark  = document.documentElement.classList.contains('dark');
    const gridClr = isDark ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.06)';
    const lblClr  = isDark ? '#94a3b8' : '#64748b';

    new Chart(document.getElementById('attendanceChart'), {
        type: 'bar',
        data: {
            labels:   @json(collect($attendanceChart)->pluck('date')),
            datasets: [{
                label: '{{ __('hr.present_absent') ?? "Present / Late" }}',
                data:  @json(collect($attendanceChart)->pluck('count')),
                backgroundColor: 'rgba(99, 102, 241, 0.75)',
                borderColor:     'rgba(99, 102, 241, 1)',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { color: lblClr, precision: 0 }, grid: { color: gridClr } },
                x: { ticks: { color: lblClr }, grid: { display: false } }
            }
        }
    });
});
</script>
@endpush
