@extends('layouts.admin')

@section('page_title', __('hr.hr_analytics'))

@section('content')
<div class="p-6 space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('hr.hr_analytics_dashboard') }}</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('hr.hr_analytics_desc') }}</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Employees -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary/10 dark:bg-primary/20 flex items-center justify-center text-primary">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider">{{ __('hr.total_employees') }}</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white mt-1">{{ $stats['total_employees'] }}</h3>
            </div>
        </div>

        <!-- Present Today -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                <i class="fas fa-calendar-check text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider">{{ __('hr.present_today') }}</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white mt-1">{{ $stats['present_today'] }}</h3>
            </div>
        </div>

        <!-- Avg Performance -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <i class="fas fa-star text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider">{{ __('hr.avg_performance') }}</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white mt-1">{{ number_format($stats['avg_performance'], 1) }}<span class="text-sm text-slate-400">/10</span></h3>
            </div>
        </div>

        <!-- Payroll Month -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                <i class="fas fa-dollar-sign text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider">{{ __('hr.payroll_current_month') }}</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white mt-1">${{ number_format($stats['total_payroll_month'], 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Attendance Chart -->
        <div class="col-span-1 lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-5">
            <h6 class="font-bold text-slate-700 dark:text-slate-200 mb-4">{{ __('hr.attendance_trend') }}</h6>
            <div class="relative h-[300px]">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Quick Links & Insights -->
        <div class="col-span-1 space-y-6">
            <!-- Recent Hires -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-5">
                <h6 class="font-bold text-slate-700 dark:text-slate-200 mb-4 flex items-center gap-2">
                    <i class="fas fa-user-plus text-primary text-xs"></i> {{ __('hr.recent_hires') }}
                </h6>
                <div class="space-y-3">
                    @forelse($recentHires as $hire)
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-500 uppercase">
                            {{ substr($hire->user->name, 0, 2) }}
                        </div>
                        <div class="flex-1">
                            <div class="text-[11px] font-black text-slate-800 dark:text-white uppercase">{{ $hire->user->name }}</div>
                            <div class="text-[9px] text-slate-500 font-bold uppercase tracking-wider">{{ $hire->department->name ?? 'N/A' }}</div>
                        </div>
                        <div class="text-[9px] text-slate-400 font-bold">{{ $hire->hire_date->format('M d') }}</div>
                    </div>
                    @empty
                    <p class="text-[10px] text-slate-400 italic text-center py-2">No recent hires</p>
                    @endforelse
                </div>
            </div>

            <!-- Expiring Contracts -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-5">
                <h6 class="font-bold text-slate-700 dark:text-slate-200 mb-4 flex items-center gap-2">
                    <i class="fas fa-file-contract text-rose-500 text-xs"></i> {{ __('hr.expiring_contracts') }}
                </h6>
                <div class="space-y-3">
                    @forelse($expiringContracts as $contract)
                    <div class="flex items-center gap-3">
                        <div class="flex-1">
                            <div class="text-[11px] font-black text-slate-800 dark:text-white uppercase">{{ $contract->user->name }}</div>
                            <div class="text-[9px] text-rose-500 font-bold uppercase tracking-wider">Expires {{ $contract->contract_end_date->format('M d, Y') }}</div>
                        </div>
                        <i class="fas fa-exclamation-circle text-rose-500 text-xs"></i>
                    </div>
                    @empty
                    <p class="text-[10px] text-slate-400 italic text-center py-2">No expiring contracts</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-5">
                <h6 class="font-bold text-slate-700 dark:text-slate-200 mb-4">{{ __('hr.hr_reports_actions') }}</h6>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.hr.reports.attendance', ['subdomain' => $current_hotel->subdomain]) }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 hover:bg-primary hover:text-white text-slate-700 dark:text-slate-300 transition group border border-slate-100 dark:border-slate-700">
                        <div class="w-10 h-10 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center shadow-sm group-hover:text-primary transition">
                            <i class="fas fa-clock text-lg"></i>
                        </div>
                        <div class="font-semibold text-sm">{{ __('hr.attendance_report') }}</div>
                    </a>
                    
                    <a href="{{ route('admin.hr.payroll.index', ['subdomain' => $current_hotel->subdomain]) }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 hover:bg-emerald-500 hover:text-white text-slate-700 dark:text-slate-300 transition group border border-slate-100 dark:border-slate-700">
                        <div class="w-10 h-10 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center shadow-sm group-hover:text-emerald-500 transition">
                            <i class="fas fa-money-bill-wave text-lg"></i>
                        </div>
                        <div class="font-semibold text-sm">{{ __('hr.payroll_summary') }}</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? '#334155' : '#f1f5f9';

    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($chartData)->pluck('date')) !!},
            datasets: [{
                label: '{{ __('hr.employees_present') }}',
                data: {!! json_encode(collect($chartData)->pluck('count')) !!},
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderColor: '#4f46e5',
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4f46e5',
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#4f46e5',
                pointHoverBorderColor: '#ffffff',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: isDark ? '#1e293b' : '#ffffff',
                    titleColor: isDark ? '#f8fafc' : '#0f172a',
                    bodyColor: isDark ? '#cbd5e1' : '#475569',
                    borderColor: isDark ? '#334155' : '#e2e8f0',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: textColor
                    },
                    grid: {
                        color: gridColor,
                        drawBorder: false,
                    }
                },
                x: {
                    ticks: {
                        color: textColor
                    },
                    grid: {
                        display: false,
                        drawBorder: false,
                    }
                }
            }
        }
    });

    // Handle dark mode toggle if user switches it dynamically
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'class') {
                const isDarkNow = document.documentElement.classList.contains('dark');
                attendanceChart.options.scales.x.ticks.color = isDarkNow ? '#94a3b8' : '#64748b';
                attendanceChart.options.scales.y.ticks.color = isDarkNow ? '#94a3b8' : '#64748b';
                attendanceChart.options.scales.y.grid.color = isDarkNow ? '#334155' : '#f1f5f9';
                attendanceChart.options.plugins.tooltip.backgroundColor = isDarkNow ? '#1e293b' : '#ffffff';
                attendanceChart.options.plugins.tooltip.titleColor = isDarkNow ? '#f8fafc' : '#0f172a';
                attendanceChart.options.plugins.tooltip.bodyColor = isDarkNow ? '#cbd5e1' : '#475569';
                attendanceChart.options.plugins.tooltip.borderColor = isDarkNow ? '#334155' : '#e2e8f0';
                attendanceChart.update();
            }
        });
    });
    observer.observe(document.documentElement, { attributes: true });
</script>
@endpush
