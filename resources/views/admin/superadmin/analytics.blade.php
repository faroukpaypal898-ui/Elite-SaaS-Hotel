@extends('layouts.superadmin')

@section('title', 'Platform Analytics')
@section('page_title', 'Analytics & Insights')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-black text-slate-800 dark:text-white">Platform Analytics</h2>
    <p class="text-xs text-slate-400 mt-0.5">Deep insights into SaaS performance over the last 12 months.</p>
</div>

{{-- Top Row: Revenue & Bookings --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Monthly Platform Revenue --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4">Monthly Platform Revenue</h3>
        <div class="h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    {{-- Monthly Bookings Trend --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4">Bookings Trend</h3>
        <div class="h-64">
            <canvas id="bookingsChart"></canvas>
        </div>
    </div>
</div>

{{-- Bottom Row: Hotel Growth, Top Hotels, Subscription Distribution --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    {{-- Hotel Growth --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4">New Hotel Growth</h3>
        <div class="h-52">
            <canvas id="hotelGrowthChart"></canvas>
        </div>
    </div>

    {{-- Top Hotels by Revenue (Bar) --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4">Top Hotels Revenue</h3>
        <div class="h-52">
            <canvas id="hotelRevenueChart"></canvas>
        </div>
    </div>

    {{-- Subscription Distribution --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm flex flex-col">
        <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4">Subscription Distribution</h3>
        <div class="flex-1 min-h-[200px] flex items-center justify-center">
            <canvas id="subscriptionChart"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Shared Chart Settings
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.family = "'Urbanist', sans-serif";
        const gridColor = document.documentElement.classList.contains('dark') ? '#334155' : '#f1f5f9';

        // 1. Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($revenueChart->pluck('label')),
                datasets: [{
                    label: 'Revenue (USD)',
                    data: @json($revenueChart->pluck('value')->map(fn($v) => $v / 100)),
                    borderColor: '#10b981', // emerald-500
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { border: { display: false }, grid: { color: gridColor } },
                    x: { border: { display: false }, grid: { display: false } }
                }
            }
        });

        // 2. Bookings Chart
        const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        new Chart(bookingsCtx, {
            type: 'bar',
            data: {
                labels: @json($bookingsChart->pluck('label')),
                datasets: [{
                    label: 'Bookings',
                    data: @json($bookingsChart->pluck('value')),
                    backgroundColor: '#6366f1', // indigo-500
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { border: { display: false }, grid: { color: gridColor }, beginAtZero: true },
                    x: { border: { display: false }, grid: { display: false } }
                }
            }
        });

        // 3. Hotel Growth Chart
        const growthCtx = document.getElementById('hotelGrowthChart').getContext('2d');
        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: @json($hotelGrowthChart->pluck('label')),
                datasets: [{
                    label: 'New Hotels',
                    data: @json($hotelGrowthChart->pluck('value')),
                    borderColor: '#f59e0b', // amber-500
                    borderWidth: 3,
                    tension: 0.4,
                    pointBackgroundColor: '#f59e0b'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { border: { display: false }, grid: { color: gridColor }, beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { border: { display: false }, grid: { display: false } }
                }
            }
        });

        // 4. Hotel Revenue Chart
        const hotelRevenueCtx = document.getElementById('hotelRevenueChart').getContext('2d');
        new Chart(hotelRevenueCtx, {
            type: 'bar',
            data: {
                labels: @json($hotelRevenueChart->pluck('name')),
                datasets: [{
                    label: 'Revenue (USD)',
                    data: @json($hotelRevenueChart->pluck('revenue')->map(fn($v) => $v / 100)),
                    backgroundColor: '#8b5cf6', // violet-500
                    borderRadius: 4,
                    barPercentage: 0.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { border: { display: false }, grid: { color: gridColor } },
                    x: { border: { display: false }, grid: { display: false }, ticks: { maxRotation: 45, minRotation: 45 } }
                }
            }
        });

        // 5. Subscription Distribution
        const subCtx = document.getElementById('subscriptionChart').getContext('2d');
        new Chart(subCtx, {
            type: 'doughnut',
            data: {
                labels: @json($subscriptionDistribution->pluck('plan_name')),
                datasets: [{
                    data: @json($subscriptionDistribution->pluck('hotel_count')),
                    backgroundColor: [
                        '#6366f1', // indigo
                        '#10b981', // emerald
                        '#f59e0b', // amber
                        '#8b5cf6', // violet
                        '#ef4444'  // rose
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endpush
@endsection
