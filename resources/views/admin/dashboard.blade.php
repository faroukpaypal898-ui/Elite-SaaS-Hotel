@extends('layouts.admin')

@section('title', __('nav.dashboard'))
@section('page_title', __('nav.dashboard'))

@section('content')

{{-- ── ROW 1: KPI Cards ──────────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-8">

    {{-- Revenue Today --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                <i class="fa-solid fa-arrow-trend-up text-lg"></i>
            </div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-0.5 rounded-full">{{ __('admin.today') }}</span>
        </div>
        <div>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase tracking-wider">{{ __('admin.revenue_today') }}</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-0.5">${{ number_format($revenueToday, 0) }}</p>
        </div>
        <p class="text-xs text-slate-400">{{ __('admin.revenue_month') }}: <span class="font-bold text-slate-600 dark:text-slate-300">${{ number_format($revenueMonth, 0) }}</span></p>
    </div>

    {{-- Occupancy Rate --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                <i class="fa-solid fa-hotel text-lg"></i>
            </div>
            <span class="text-[11px] font-bold uppercase tracking-widest {{ $occupancyRate >= 70 ? 'text-emerald-500 bg-emerald-50 dark:bg-emerald-900/30' : 'text-amber-500 bg-amber-50 dark:bg-amber-900/30' }} px-2 py-0.5 rounded-full">{{ __('admin.live') }}</span>
        </div>
        <div>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase tracking-wider">{{ __('admin.occupancy_rate') }}</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-0.5">{{ $occupancyRate }}<span class="text-lg font-semibold text-slate-400">%</span></p>
        </div>
        <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-1.5">
            <div class="h-1.5 rounded-full {{ $occupancyRate >= 70 ? 'bg-emerald-500' : 'bg-amber-400' }}" style="width: {{ $occupancyRate }}%"></div>
        </div>
    </div>

    {{-- ADR (Average Daily Rate) --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <i class="fa-solid fa-tag text-lg"></i>
            </div>
            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ __('admin.kpi') }}</span>
        </div>
        <div>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase tracking-wider">{{ __('admin.adr') }}</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-0.5">${{ $stats['adr'] }}</p>
        </div>
        <p class="text-[10px] text-slate-400 uppercase tracking-tighter">{{ __('admin.adr_desc') }}</p>
    </div>

    {{-- RevPAR --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <div class="w-11 h-11 rounded-xl bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center text-rose-600 dark:text-rose-400">
                <i class="fa-solid fa-chart-line text-lg"></i>
            </div>
            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ __('admin.kpi') }}</span>
        </div>
        <div>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium uppercase tracking-wider">{{ __('admin.revpar') }}</p>
            <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-0.5">${{ $stats['revpar'] }}</p>
        </div>
        <p class="text-[10px] text-slate-400 uppercase tracking-tighter">{{ __('admin.revpar_desc') }}</p>
    </div>

    {{-- Total Revenue --}}
    <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl shadow-lg p-6 flex flex-col gap-3 text-white">
        <div class="flex items-center justify-between">
            <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center">
                <i class="fa-solid fa-coins text-lg"></i>
            </div>
            <span class="text-[11px] font-bold uppercase tracking-widest bg-white/20 px-2 py-0.5 rounded-full">{{ __('admin.all_time') }}</span>
        </div>
        <div>
            <p class="text-xs text-white/70 font-medium uppercase tracking-wider">{{ __('admin.revenue_total') }}</p>
            <p class="text-3xl font-extrabold mt-0.5">${{ number_format($revenueTotal, 0) }}</p>
        </div>
        <p class="text-xs text-white/60">{{ __('admin.active_rooms') }}: <span class="font-bold text-white">{{ $stats['rooms_count'] }}</span></p>
    </div>

</div>

{{-- ── ROW 2: Charts ─────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

    {{-- Bookings + Revenue Line Chart (2/3 width) --}}
    <div class="xl:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-base font-bold text-slate-800 dark:text-white">{{ __('admin.performance_overview') }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('admin.performance_desc') }}</p>
            </div>
        </div>
        <div id="performanceChart" class="h-64"></div>
    </div>

    {{-- Booking Status Donut (1/3 width) --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-800 dark:text-white">{{ __('admin.booking_status') }}</h3>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('admin.booking_status_desc') }}</p>
        </div>
        <div id="statusDonut" class="h-56"></div>
        <div class="mt-4 space-y-2">
            @foreach(['pending' => ['amber', __('bookings.pending')], 'confirmed' => ['emerald', __('bookings.confirmed')], 'cancelled' => ['red', __('bookings.cancelled')], 'completed' => ['indigo', __('bookings.completed')]] as $key => $info)
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-{{ $info[0] }}-500"></div>
                    <span class="text-slate-600 dark:text-slate-400">{{ $info[1] }}</span>
                </div>
                <span class="font-bold text-slate-800 dark:text-white">{{ $statusBreakdown[$key] ?? 0 }}</span>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- ── ROW 3: Recent Bookings ────────────────────────────────────── --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
    <div class="flex items-center justify-between p-6 border-b border-slate-100 dark:border-slate-700">
        <div>
            <h3 class="text-base font-bold text-slate-800 dark:text-white">{{ __('admin.recent_bookings') }}</h3>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('admin.recent_bookings') }}</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 uppercase tracking-widest">{{ __('common.view_all') }} →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left rtl:text-right border-b border-slate-50 dark:border-slate-700">
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('bookings.booking_id') }}</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('admin.guest_name') }}</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('admin.room') }}</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('admin.check_in') }}</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('admin.amount') }}</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('admin.status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($recentBookings as $booking)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4 text-xs font-mono font-bold text-indigo-600">{{ $booking->booking_number }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $booking->user->name ?? __('common.na') }}</div>
                        <div class="text-xs text-slate-400">{{ $booking->user->email ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $booking->variant->room->name ?? __('common.na') }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">{{ \Carbon\Carbon::parse($booking->check_in)->translatedFormat('j M Y') }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-white">${{ number_format($booking->total_amount, 0) }}</td>
                    <td class="px-6 py-4">
                        @php
                            $colors = ['confirmed' => 'emerald', 'pending' => 'amber', 'cancelled' => 'red', 'completed' => 'indigo', 'cancel_pending' => 'orange'];
                            $color = $colors[$booking->status] ?? 'slate';
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-{{ $color }}-50 dark:bg-{{ $color }}-900/20 text-{{ $color }}-600 dark:text-{{ $color }}-400 capitalize">
                            {{ __('bookings.' . $booking->status) ?? str_replace('_', ' ', $booking->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400 text-sm">{{ __('admin.no_bookings_yet') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? '#1e293b' : '#f1f5f9';

    // ── Performance Chart (Line + Area) ──────────────────
    const chartDays   = @json($chartDays);
    const chartCounts = @json($chartCounts);
    const chartRevenue = @json($chartRevenue);

    new ApexCharts(document.querySelector("#performanceChart"), {
        series: [
            { name: '{{ __('admin.bookings') }}',  type: 'bar',    data: chartCounts  },
            { name: '{{ __('admin.revenue') }} $', type: 'area',   data: chartRevenue }
        ],
        chart: { height: 256, type: 'line', toolbar: { show: false }, background: 'transparent' },
        colors: ['#6366f1', '#10b981'],
        stroke: { width: [0, 3], curve: 'smooth' },
        fill: { type: ['solid', 'gradient'], gradient: { opacityFrom: 0.25, opacityTo: 0 } },
        dataLabels: { enabled: false },
        xaxis: { categories: chartDays, labels: { style: { colors: textColor, fontSize: '11px' }, rotate: -30 }, axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: [
            { title: { text: '{{ __('admin.bookings') }}', style: { color: textColor } }, labels: { style: { colors: textColor } } },
            { opposite: true, title: { text: '{{ __('admin.revenue') }} ($)', style: { color: textColor } }, labels: { formatter: v => '$'+Math.round(v), style: { colors: textColor } } }
        ],
        grid: { borderColor: gridColor },
        legend: { labels: { colors: textColor } },
        tooltip: { theme: isDark ? 'dark' : 'light' }
    }).render();

    // ── Status Donut ──────────────────────────────────────
    const statusData = @json(array_values($statusBreakdown));
    const statusLabels = @json(array_keys($statusBreakdown));

    new ApexCharts(document.querySelector("#statusDonut"), {
        series: statusData.length ? statusData : [1],
        chart: { type: 'donut', height: 224, background: 'transparent' },
        labels: statusData.length ? statusLabels.map(s => s.charAt(0).toUpperCase() + s.slice(1)) : ['{{ __('admin.no_data') }}'],
        colors: ['#f59e0b','#10b981','#ef4444','#6366f1','#f97316'],
        legend: { show: false },
        dataLabels: { enabled: false },
        plotOptions: { pie: { donut: { size: '72%', labels: { show: true, total: { show: true, label: '{{ __('admin.total') }}', color: textColor, formatter: () => statusData.reduce((a,b) => a+b, 0) } } } } },
        tooltip: { theme: isDark ? 'dark' : 'light' }
    }).render();

});
</script>
@endpush
