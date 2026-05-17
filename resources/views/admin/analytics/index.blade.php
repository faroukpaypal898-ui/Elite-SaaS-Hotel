@extends('layouts.admin')

@section('title', 'Business Intelligence Dashboard')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h3 class="text-3xl font-black text-slate-800 dark:text-white">BI Dashboard</h3>
        <p class="text-slate-500 text-sm">Advanced data analytics and performance insights</p>
    </div>
    
    <form action="{{ route('admin.analytics.index') }}" method="GET" class="flex gap-3 bg-white dark:bg-slate-800 p-2 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <input type="date" name="start_date" value="{{ $startDate->toDateString() }}" class="bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-xs font-bold px-4 py-2 focus:ring-0">
        <input type="date" name="end_date" value="{{ $endDate->toDateString() }}" class="bg-slate-50 dark:bg-slate-900 border-none rounded-xl text-xs font-bold px-4 py-2 focus:ring-0">
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-700 transition">
            Update
        </button>
        <div class="flex border-l border-slate-100 dark:border-slate-700 ml-2 pl-4 gap-2">
            <a href="{{ route('admin.analytics.export', ['start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString(), 'type' => 'excel']) }}" class="text-slate-400 hover:text-emerald-500 transition p-2">
                <i class="fa-solid fa-file-excel text-lg"></i>
            </a>
            <a href="{{ route('admin.analytics.export', ['start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString(), 'type' => 'pdf']) }}" class="text-slate-400 hover:text-rose-500 transition p-2">
                <i class="fa-solid fa-file-pdf text-lg"></i>
            </a>
        </div>
    </form>
</div>

<!-- Key Performance Indicators (KPIs) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Revenue</p>
        <h4 class="text-2xl font-black text-slate-800 dark:text-white">${{ number_format($totalRev, 2) }}</h4>
        <div class="mt-4 flex items-center text-emerald-500 text-[10px] font-bold">
            <i class="fa-solid fa-arrow-trend-up mr-1"></i> +12.5% vs prev month
        </div>
    </div>
    
    <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Avg Occupancy</p>
        <h4 class="text-2xl font-black text-slate-800 dark:text-white">{{ round($avgOccupancy, 1) }}%</h4>
        <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-900 rounded-full mt-4 overflow-hidden">
            <div class="h-full bg-indigo-600" style="width: {{ $avgOccupancy }}%"></div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Avg RevPAR</p>
        <h4 class="text-2xl font-black text-slate-800 dark:text-white">${{ number_format($avgRevpar, 2) }}</h4>
        <p class="text-[10px] text-slate-400 mt-4">Revenue Per Available Room</p>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Avg Length of Stay</p>
        <h4 class="text-2xl font-black text-slate-800 dark:text-white">{{ $guestAnalysis['avg_los'] }} Nights</h4>
        <p class="text-[10px] text-slate-400 mt-4">Based on completed stays</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex justify-between items-center mb-8">
            <h4 class="font-black text-slate-800 dark:text-white">Revenue Mix</h4>
            <div class="flex gap-4">
                <div class="flex items-center text-[10px] font-bold text-slate-500">
                    <span class="w-2 h-2 rounded-full bg-indigo-600 mr-2"></span> Room Revenue
                </div>
                <div class="flex items-center text-[10px] font-bold text-slate-500">
                    <span class="w-2 h-2 rounded-full bg-rose-500 mr-2"></span> Restaurant
                </div>
            </div>
        </div>
        <div class="h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- AI Insights -->
    <div class="lg:col-span-1 bg-slate-900 rounded-3xl p-8 text-white">
        <h4 class="font-black mb-6 flex items-center">
            <i class="fa-solid fa-wand-magic-sparkles text-indigo-400 mr-2"></i> Smart Insights
        </h4>
        <div class="space-y-6">
            @foreach($insights as $insight)
            <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                <div class="flex items-center mb-2">
                    <span class="w-2 h-2 rounded-full {{ $insight['type'] == 'warning' ? 'bg-amber-400' : ($insight['type'] == 'success' ? 'bg-emerald-400' : 'bg-indigo-400') }} mr-2"></span>
                    <h5 class="text-xs font-black uppercase tracking-widest">{{ $insight['title'] }}</h5>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed">{{ $insight['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Guest Origin -->
    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <h4 class="font-black text-slate-800 dark:text-white mb-6">Guest Origin Analysis</h4>
        <div class="space-y-6">
            @foreach($guestAnalysis['top_countries'] as $country)
            <div>
                <div class="flex justify-between text-xs font-bold text-slate-600 dark:text-slate-400 mb-2">
                    <span>{{ $country->country ?: 'Unknown' }}</span>
                    <span>{{ $country->count }} Bookings</span>
                </div>
                <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-900 rounded-full overflow-hidden">
                    <div class="h-full bg-indigo-500" style="width: {{ min(100, ($country->count / $guestAnalysis['top_countries']->max('count')) * 100) }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Branch Performance -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <h4 class="font-black text-slate-800 dark:text-white mb-6">Branch Comparison</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <th class="pb-4">Branch Name</th>
                        <th class="pb-4 text-center">Rooms</th>
                        <th class="pb-4 text-center">Bookings</th>
                        <th class="pb-4 text-right">Total Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @foreach($branchComparison as $branch)
                    <tr>
                        <td class="py-4 text-sm font-bold text-slate-800 dark:text-white">{{ $branch['name'] }}</td>
                        <td class="py-4 text-sm text-center text-slate-600 dark:text-slate-400 font-bold">{{ $branch['rooms'] }}</td>
                        <td class="py-4 text-sm text-center text-slate-600 dark:text-slate-400 font-bold">{{ $branch['bookings'] }}</td>
                        <td class="py-4 text-sm text-right font-black text-indigo-600">${{ number_format($branch['revenue'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [
            {
                label: 'Room Revenue',
                data: {!! json_encode($revenueData) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointRadius: 0
            },
            {
                label: 'Restaurant',
                data: {!! json_encode($restaurantData) !!},
                borderColor: '#f43f5e',
                borderWidth: 2,
                borderDash: [5, 5],
                tension: 0.4,
                pointRadius: 0
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)' },
                ticks: { font: { size: 10, weight: 'bold' } }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 10, weight: 'bold' } }
            }
        }
    }
});
</script>
@endsection
