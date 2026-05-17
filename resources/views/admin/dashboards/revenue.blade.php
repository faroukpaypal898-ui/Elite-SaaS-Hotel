@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Finance & Distribution Division</p>
            <h1 class="text-2xl font-bold text-slate-800">Yield Management Dashboard</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold border border-indigo-200">Markets Bullish</span>
            <span class="text-slate-400 text-sm italic">{{ now()->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Revenue KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-50 rounded-xl">
                    <i class="fa-solid fa-chart-line text-indigo-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">RevPAR</p>
                    <h3 class="text-2xl font-bold text-slate-800">AED {{ number_format($revPar, 2) }}</h3>
                </div>
            </div>
            <p class="mt-4 text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                <i class="fa-solid fa-arrow-up"></i> 12% vs LY
            </p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 rounded-xl">
                    <i class="fa-solid fa-money-bill-trend-up text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">ADR</p>
                    <h3 class="text-2xl font-bold text-slate-800">AED {{ number_format($adr, 2) }}</h3>
                </div>
            </div>
            <p class="mt-4 text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                <i class="fa-solid fa-arrow-up"></i> 5% vs Budget
            </p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-teal-50 rounded-xl">
                    <i class="fa-solid fa-percent text-teal-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Occupancy</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $occupancyRate }}%</h3>
                </div>
            </div>
            <p class="mt-4 text-[10px] text-slate-400 font-bold flex items-center gap-1">
                <i class="fa-solid fa-minus"></i> Stable
            </p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-amber-50 rounded-xl">
                    <i class="fa-solid fa-wallet text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">TRevPAR</p>
                    <h3 class="text-2xl font-bold text-slate-800">AED {{ number_format($tRevPar, 2) }}</h3>
                </div>
            </div>
            <p class="mt-4 text-[10px] text-rose-600 font-bold flex items-center gap-1">
                <i class="fa-solid fa-arrow-down"></i> 2% F&B Lag
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Distribution Channels -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-bold text-slate-800">Channel Production</h3>
                <button class="text-indigo-600 text-xs font-bold hover:underline">Apply Yield Rule</button>
            </div>
            <div class="space-y-6">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-slate-700">Direct Website (Brand.com)</span>
                        <span class="text-[10px] font-bold text-emerald-600">35% Production</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500" style="width: 35%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-slate-700">Booking.com / Expedia</span>
                        <span class="text-[10px] font-bold text-indigo-600">45% Production</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500" style="width: 45%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-slate-700">GDS / Corporate</span>
                        <span class="text-[10px] font-bold text-amber-600">20% Production</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500" style="width: 20%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Yield Alerts -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-robot text-indigo-400"></i>
                Yield Recommendations
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                    <p class="text-xs font-bold text-indigo-800 mb-1">High Demand Alert: Dec 24-28</p>
                    <p class="text-[10px] text-indigo-600 leading-relaxed mb-3">Occupancy reaching 92%. Recommend +15% price increase on BAR (Best Available Rate).</p>
                    <button class="w-full py-2 bg-indigo-600 text-white text-[10px] font-bold rounded-lg hover:bg-indigo-700 transition uppercase tracking-wider">Execute Adjustment</button>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <p class="text-xs font-bold text-slate-800 mb-1">Market Comp-Set Index</p>
                    <div class="flex justify-between text-[10px] font-bold text-slate-500">
                        <span>Price Index: 1.05</span>
                        <span class="text-emerald-600">Leader</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
