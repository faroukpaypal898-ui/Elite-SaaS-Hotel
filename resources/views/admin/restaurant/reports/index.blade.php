@extends('layouts.admin')

@section('title', 'Restaurant Analytics')

@section('content')
<div class="mb-8">
    <h3 class="text-2xl font-black text-slate-800 dark:text-white">Restaurant Analytics</h3>
    <p class="text-slate-500 text-sm">Revenue and sales performance overview</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
            <h4 class="font-black text-slate-800 dark:text-white uppercase tracking-wider text-sm">Daily Sales (Last 30 Days)</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-700/50">
                        <th class="px-6 py-3 text-[10px] font-bold uppercase text-slate-400">Date</th>
                        <th class="px-6 py-3 text-[10px] font-bold uppercase text-slate-400">Orders</th>
                        <th class="px-6 py-3 text-[10px] font-bold uppercase text-slate-400 text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($dailySales as $sale)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300 font-bold">{{ $sale->date }}</td>
                        <td class="px-6 py-4 text-sm text-slate-800 dark:text-white font-black">{{ $sale->count }}</td>
                        <td class="px-6 py-4 text-sm text-indigo-600 font-black text-right">${{ number_format($sale->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
            <h4 class="font-black text-slate-800 dark:text-white uppercase tracking-wider text-sm">Best Selling Items</h4>
        </div>
        <div class="p-6">
            <div class="space-y-6">
                @foreach($topItems as $item)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-400 mr-4">
                            <i class="fa-solid fa-fire text-orange-500"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $item->menuItem->name ?? 'Deleted Item' }}</p>
                            <p class="text-[10px] text-slate-500">{{ $item->total_qty }} units sold</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black text-slate-800 dark:text-white">${{ number_format($item->total_revenue, 2) }}</p>
                        <div class="w-24 h-1.5 bg-slate-100 dark:bg-slate-900 rounded-full mt-2 overflow-hidden">
                            <div class="h-full bg-indigo-600" style="width: {{ min(100, ($item->total_revenue / ($topItems->first()->total_revenue ?? 1)) * 100) }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
