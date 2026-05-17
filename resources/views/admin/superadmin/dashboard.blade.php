@extends('layouts.superadmin')
@section('title', 'Super Admin Dashboard')
@section('page_title', 'Platform Dashboard')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #hotelMap { 
        height: 500px !important; 
        width: 100% !important;
        border-radius: 1.5rem; 
        z-index: 10; 
        background: #0f172a; /* Fallback for dark theme */
    }
    .leaflet-container { background: #0f172a !important; }
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════════════
     KPI STAT CARDS
═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

    {{-- Total Hotels --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Hotels</span>
            <div class="w-9 h-9 rounded-xl bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center">
                <i class="fa-solid fa-city text-violet-500 text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($totalHotels) }}</div>
        <div class="flex items-center gap-2 mt-2">
            <span class="text-xs font-semibold text-emerald-500"><i class="fa-solid fa-circle text-[6px] mr-1"></i>{{ $activeHotels }} active</span>
            @if($suspendedHotels > 0)
                <span class="text-xs font-semibold text-rose-400"><i class="fa-solid fa-circle text-[6px] mr-1"></i>{{ $suspendedHotels }} suspended</span>
            @endif
        </div>
    </div>

    {{-- Platform Revenue --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Revenue</span>
            <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center">
                <i class="fa-solid fa-dollar-sign text-emerald-500 text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-black text-slate-800 dark:text-white">${{ number_format($totalRevenue, 0) }}</div>
        <div class="text-xs text-slate-400 mt-2 font-medium">
            <span class="text-emerald-500 font-semibold">${{ number_format($revenueThisMonth, 0) }}</span> this month
        </div>
    </div>

    {{-- Total Bookings --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Bookings</span>
            <div class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center">
                <i class="fa-solid fa-calendar-check text-indigo-500 text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($totalBookings) }}</div>
        <div class="text-xs text-slate-400 mt-2 font-medium">Across all hotels on the platform</div>
    </div>

    {{-- New Hotels This Month --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-widest text-slate-400">New This Month</span>
            <div class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center">
                <i class="fa-solid fa-bolt text-amber-400 text-sm"></i>
            </div>
        </div>
        <div class="text-3xl font-black text-slate-800 dark:text-white">{{ $newHotelsMonth }}</div>
        <div class="text-xs text-slate-400 mt-2 font-medium">
            <span class="text-amber-500 font-semibold">{{ $totalStaff }}</span> total staff users
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════
     TRIAL EXPIRY WARNINGS
═══════════════════════════════════════════════ --}}
{{-- ═══════════════════════════════════════════════
     PHASE 7: GROWTH INTELLIGENCE & GLOBAL MONITOR
═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-4 gap-6 mb-8">
    
    {{-- Advanced Metrics Sidebar --}}
    <div class="space-y-6">
        {{-- MoM Growth Card --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">MoM Growth</p>
            <div class="flex items-center gap-3">
                <div class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($momHotelGrowth, 1) }}%</div>
                <span class="{{ $momHotelGrowth >= 0 ? 'text-emerald-500' : 'text-rose-500' }} text-xs font-bold">
                    <i class="fa-solid fa-arrow-{{ $momHotelGrowth >= 0 ? 'up' : 'down' }} mr-1"></i>
                </span>
            </div>
            <p class="text-[10px] text-slate-500 mt-1 font-medium italic">Hotel onboarding velocity</p>
        </div>

        {{-- Churn Rate Card --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Platform Churn</p>
            <div class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($churnRate, 1) }}%</div>
            <div class="w-full bg-slate-100 dark:bg-slate-700 h-1.5 rounded-full mt-3 overflow-hidden">
                <div class="bg-rose-500 h-full" style="width: {{ $churnRate }}%"></div>
            </div>
        </div>

        {{-- Forecast Card --}}
        <div class="bg-gradient-to-br from-indigo-600 to-violet-700 p-5 rounded-2xl shadow-lg text-white">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[10px] font-black uppercase tracking-widest text-white/70 text-sm">Revenue Forecast</p>
                <i class="fa-solid fa-wand-magic-sparkles text-xs animate-pulse"></i>
            </div>
            <div class="text-2xl font-black">${{ number_format($forecastRevenue, 0) }}</div>
            <p class="text-[10px] text-white/60 mt-2 leading-relaxed">Projected earnings for next month based on onboarding trends.</p>
        </div>
    </div>

    {{-- Interactive Global Map --}}
    <div class="xl:col-span-3">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm p-4 h-full flex flex-col">
            <div class="flex items-center justify-between px-4 py-3">
                <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-earth-americas text-indigo-500"></i> Global Fleet Distribution
                </h3>
                <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $mapHotels->count() }} marked instances</span>
            </div>
            <div id="hotelMap" class="flex-1 min-h-[400px]"></div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════
     PLATFORM GROWTH & ANALYTICS CHARTS
═══════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 my-8">
    
    {{-- Main Growth Chart --}}
    <div class="xl:col-span-2 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-lg font-black text-slate-800 dark:text-white uppercase tracking-tighter">Network Expansion</h3>
                <p class="text-xs text-slate-400 mt-0.5">Revenue vs Hotel Onboarding – Last 12 Months</p>
            </div>
            <div class="flex items-center gap-4 text-[10px] font-black uppercase tracking-widest">
                <span class="flex items-center gap-1.5 text-indigo-500"><i class="fa-solid fa-circle text-[6px]"></i> Revenue</span>
                <span class="flex items-center gap-1.5 text-emerald-500"><i class="fa-solid fa-circle text-[6px]"></i> New Hotels</span>
            </div>
        </div>
        <div id="growthChart" class="h-80"></div>
    </div>

    {{-- Platform Pulse --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm p-8">
        <div class="mb-8">
            <h3 class="text-lg font-black text-slate-800 dark:text-white uppercase tracking-tighter">Platform Pulse</h3>
            <p class="text-xs text-slate-400 mt-0.5">Activity Intensity across all instances</p>
        </div>
        <div id="pulseChart" class="h-64"></div>
        <div class="mt-8 p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Audit Log Health</p>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed font-medium">Tracking {{ number_format(array_sum($activityData)) }} system events globally this year.</p>
        </div>
    </div>

</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
    {{-- Plan Distribution --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm p-8">
        <div class="mb-6 text-center">
            <h3 class="text-lg font-black text-slate-800 dark:text-white uppercase tracking-tighter">Subscription Split</h3>
            <p class="text-xs text-slate-400 mt-0.5">Market share by plan</p>
        </div>
        <div id="planDonut" class="h-64"></div>
        <div class="mt-8 grid grid-cols-2 gap-3">
            @foreach($planLabels as $index => $label)
            <div class="p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-indigo-200 transition-colors">
                <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest truncate">{{ $label }}</p>
                <div class="flex items-end justify-between mt-1">
                    <p class="text-base font-black text-slate-800 dark:text-white leading-none">{{ $planCounts[$index] }}</p>
                    <p class="text-[8px] font-bold text-slate-500 uppercase">hotels</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Existing lists (Top Hotels & Recent) adjusted to 2 columns in the row or kept as before --}}
    <div class="xl:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
        {{-- Top Hotels by Revenue --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col h-full">
            <div class="flex items-center justify-between px-8 py-5 border-b border-slate-100 dark:border-slate-700">
                <h2 class="font-black text-slate-800 dark:text-white text-xs uppercase tracking-widest">Global Top Earners</h2>
            </div>
            <div class="divide-y divide-slate-50 dark:divide-slate-700/50 flex-1">
                @forelse($topHotels as $i => $hotel)
                <div class="flex items-center gap-4 px-8 py-4 hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <span class="text-xl font-black w-8 text-center text-slate-200 dark:text-slate-700 italic">0{{ $i + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-black text-slate-800 dark:text-white truncate">{{ $hotel->name }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $hotel->subdomain }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black text-emerald-600">${{ number_format(($hotel->revenue_usd ?? 0), 0) }}</p>
                    </div>
                </div>
                @empty
                <div class="px-8 py-10 text-center text-slate-400 text-sm italic">Pending data collection.</div>
                @endforelse
            </div>
        </div>

        {{-- Recently Added Hotels --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col h-full">
            <div class="flex items-center justify-between px-8 py-5 border-b border-slate-100 dark:border-slate-700">
                <h2 class="font-black text-slate-800 dark:text-white text-xs uppercase tracking-widest">Recent Onboarding</h2>
            </div>
            <div class="divide-y divide-slate-50 dark:divide-slate-700/50 flex-1">
                @forelse($recentHotels as $hotel)
                <a href="{{ route('superadmin.hotels.show', $hotel) }}" class="flex items-center gap-4 px-8 py-4 hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition group">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-xs flex-shrink-0 text-white shadow-sm" style="background: {{ $hotel->primary_color ?? '#4f46e5' }}20; color: {{ $hotel->primary_color ?? '#4f46e5' }}">
                        {{ strtoupper(substr($hotel->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-black text-slate-800 dark:text-white truncate group-hover:text-indigo-600 transition">{{ $hotel->name }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $hotel->subscriptionPlan->name ?? 'Free' }}</p>
                    </div>
                </a>
                @empty
                <div class="px-8 py-10 text-center text-slate-400 text-sm italic">Waiting for new registrations.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── Leaflet Map Initialization ──────────────────
    const map = L.map('hotelMap', {
        center: [20, 0],
        zoom: 2,
        zoomControl: false,
        attributionControl: false
    });

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19
    }).addTo(map);

    const hotels = @json($mapHotels);
    const markers = [];

    hotels.forEach(hotel => {
        if (hotel.latitude && hotel.longitude) {
            const marker = L.circleMarker([hotel.latitude, hotel.longitude], {
                radius: 6,
                fillColor: hotel.subscription_status === 'active' ? '#10b981' : '#f59e0b',
                color: '#fff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup(`
                <div class="p-2">
                    <p class="font-black text-slate-800 text-sm mb-1">${hotel.name}</p>
                    <p class="text-[10px] uppercase font-bold text-slate-400">${hotel.city} • ${hotel.subscription_status}</p>
                </div>
            `);
            markers.push(marker);
        }
    });

    if (markers.length > 0) {
        const group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    }

    // Fix rendering issues in containers
    setTimeout(() => {
        map.invalidateSize();
    }, 500);

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? '#1e293b' : '#f1f5f9';

    // ── Growth Chart (12 Months) ──────────────────────
    new ApexCharts(document.querySelector("#growthChart"), {
        series: [
            { name: 'Revenue', type: 'area', data: @json($revenueData).map(v => v.toFixed(0)) },
            { name: 'Onboarding', type: 'column', data: @json($hotelGrowthData) }
        ],
        chart: { 
            height: 320, 
            type: 'line', 
            toolbar: { show: false }, 
            background: 'transparent', 
            fontFamily: 'Urbanist, sans-serif',
            zoom: { enabled: false }
        },
        colors: ['#6366f1', '#10b981'],
        stroke: { width: [3, 0], curve: 'smooth' },
        fill: { 
            type: ['gradient', 'solid'], 
            gradient: { shadeIntensity: 1, opacityFrom: 0.2, opacityTo: 0.05, stops: [0, 90, 100] } 
        },
        markers: { size: [4, 0], strokeWidth: 2, hover: { size: 6 } },
        xaxis: { 
            categories: @json($chartMonths), 
            labels: { 
                rotate: -45,
                style: { colors: textColor, fontWeight: 700, fontSize: '9px' } 
            }, 
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: [
            { seriesName: 'Revenue', title: { text: null }, labels: { style: { colors: textColor, fontWeight: 700 } }, min: 0, forceNiceScale: true },
            { seriesName: 'Onboarding', opposite: true, title: { text: null }, labels: { style: { colors: textColor, fontWeight: 700 } }, min: 0, forceNiceScale: true, tickAmount: 4 }
        ],
        grid: { borderColor: gridColor, strokeDashArray: 4, padding: { left: 10, right: 10, top: 0, bottom: 0 } },
        legend: { show: false },
        tooltip: { theme: isDark ? 'dark' : 'light' }
    }).render();

    // ── Platform Pulse (Activity Intensity) ──────────
    new ApexCharts(document.querySelector("#pulseChart"), {
        series: [{ name: 'Events', data: @json($activityData) }],
        chart: { type: 'bar', height: 260, toolbar: { show: false }, background: 'transparent' },
        plotOptions: { 
            bar: { 
                borderRadius: 4, 
                columnWidth: '50%', 
                distributed: true,
                dataLabels: { position: 'top' }
            } 
        },
        colors: ['#818cf8'],
        dataLabels: { enabled: false },
        xaxis: { 
            categories: @json($chartMonths), 
            labels: { 
                show: true, 
                rotate: -45, 
                hideOverlappingLabels: true,
                style: { colors: textColor, fontSize: '8px', fontWeight: 600 } 
            }, 
            axisBorder: { show: false }, 
            axisTicks: { show: false } 
        },
        yaxis: { show: false, min: 0, forceNiceScale: true },
        grid: { show: false },
        legend: { show: false },
        tooltip: { theme: isDark ? 'dark' : 'light' }
    }).render();

    // ── Plan Distribution Donut ───────────────────────
    new ApexCharts(document.querySelector("#planDonut"), {
        series: @json($planCounts).length ? @json($planCounts).map(v => parseInt(v)) : [1],
        chart: { type: 'donut', height: 260, background: 'transparent' },
        labels: @json($planLabels).length ? @json($planLabels) : ['No Data'],
        colors: ['#6366f1', '#10b981', '#f59e0b', '#ef4444'],
        legend: { show: false },
        stroke: { show: false },
        plotOptions: { 
            pie: { 
                donut: { 
                    size: '80%', 
                    labels: { 
                        show: true, 
                        name: { show: true, fontSize: '10px', fontWeight: 700, color: textColor, offsetY: -10 },
                        value: { show: true, fontSize: '20px', fontWeight: 900, color: isDark ? '#fff' : '#1e293b', offsetY: 6, formatter: v => v },
                        total: { 
                            show: true, 
                            label: 'TOTAL', 
                            color: textColor, 
                            fontWeight: 900, 
                            fontSize: '9px',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => {
                                    return a + b
                                }, 0)
                            }
                        } 
                    } 
                } 
            } 
        },
        tooltip: { theme: isDark ? 'dark' : 'light' }
    }).render();
});
</script>
@endpush
