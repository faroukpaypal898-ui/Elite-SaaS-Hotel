@extends('layouts.admin')

@section('title', __('fb.sales_analytics'))
@section('page_title', __('fb.sales_analytics'))

@section('content')
<div class="space-y-8">
    {{-- Revenue Overview --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[3rem] border border-slate-100 dark:border-slate-700 shadow-soft">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('fb.daily_revenue') }}</p>
                    <h3 class="text-4xl font-black text-slate-900 dark:text-white">{{ number_format($dailyRevenue, 2) }} <span class="text-lg text-slate-400">{{ __('AED') }}</span></h3>
                </div>
                <div class="p-4 bg-emerald-50 dark:bg-emerald-900/30 rounded-2xl">
                    <i class="fa-solid fa-chart-line text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
            </div>
            <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500" style="width: 65%"></div>
            </div>
            <p class="mt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">{{ __('65% of Target Achieved Today') }}</p>
        </div>

        <div class="bg-white dark:bg-slate-800 p-8 rounded-[3rem] border border-slate-100 dark:border-slate-700 shadow-soft">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Monthly Revenue') }}</p>
                    <h3 class="text-4xl font-black text-indigo-600 dark:text-indigo-400">{{ number_format($monthlyRevenue, 2) }} <span class="text-lg text-slate-400">{{ __('AED') }}</span></h3>
                </div>
                <div class="p-4 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl">
                    <i class="fa-solid fa-calendar-check text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
            </div>
            <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full bg-indigo-500" style="width: 48%"></div>
            </div>
            <p class="mt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">{{ __('MTD: 48% of Monthly Goal') }}</p>
        </div>
    </div>

    {{-- Top Selling Items --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-lg font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ __('fb.top_items') }}</h3>
            <i class="fa-solid fa-crown text-amber-400 text-xl"></i>
        </div>
        <div class="p-8">
            <div class="space-y-6">
                @forelse($topItems as $item)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-400 font-black">
                            #{{ $loop->iteration }}
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-800 dark:text-white">{{ $item->name }}</p>
                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">{{ $item->total_qty }} Units Sold</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-32 h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-primary" style="width: {{ ($item->total_qty / $topItems->first()->total_qty) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-400 font-bold">No sales data available yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
