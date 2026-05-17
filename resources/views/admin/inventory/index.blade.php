@extends('layouts.admin')

@section('title', 'Supply Chain & Inventory')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Supply Chain & Assets</h1>
            <p class="text-slate-500 mt-2">Monitor stock levels, manage vendors, and streamline purchase orders.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.inventory.purchase-orders.index') }}" class="bg-slate-900 dark:bg-slate-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:opacity-90 transition flex items-center gap-2 shadow-lg">
                <i class="fa-solid fa-cart-shopping"></i> Purchase Orders
            </a>
            <a href="{{ route('admin.inventory.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-100 dark:shadow-none transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Supply
            </a>
        </div>
    </div>

    <!-- Inventory Health -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Assets</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($items->total()) }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-rose-100 dark:border-rose-900/20 shadow-sm group">
            <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest mb-1">Critical Stock</p>
            <div class="flex items-center gap-3">
                <h4 class="text-3xl font-black text-rose-600">{{ $lowStockCount }}</h4>
                <i class="fa-solid fa-triangle-exclamation text-rose-300 animate-pulse"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-1">Suppliers Active</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">{{ $activeSuppliersCount }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest mb-1">Inventory Value</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">${{ number_format($totalValuation, 0) }}</h4>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <h4 class="font-black text-slate-800 dark:text-white tracking-tight">Stock Directory</h4>
            <div class="flex gap-2">
                <button class="px-4 py-2 bg-slate-50 dark:bg-slate-900 text-slate-400 rounded-xl text-[10px] font-black uppercase tracking-widest">Filter</button>
                <button class="px-4 py-2 bg-slate-50 dark:bg-slate-900 text-slate-400 rounded-xl text-[10px] font-black uppercase tracking-widest">Export</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 dark:bg-slate-900/50">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Item & Category</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Stock Level</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Threshold</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Valuation</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Health</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @foreach($items as $item)
                    <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-100 dark:bg-slate-900 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-indigo-600 transition-colors">
                                    <i class="fa-solid fa-box-archive"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 dark:text-white">{{ $item->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $item->category }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-black text-slate-800 dark:text-white">{{ number_format($item->current_stock) }}</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">{{ $item->unit }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-sm text-slate-500 font-medium">
                            Min: {{ number_format($item->min_stock_level) }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-black text-slate-800 dark:text-white">${{ number_format($item->last_purchase_price, 2) }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase">Avg Cost</div>
                        </td>
                        <td class="px-8 py-6">
                            @if($item->current_stock <= $item->min_stock_level)
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-rose-50 dark:bg-rose-900/20 text-rose-600 border border-rose-100 dark:border-rose-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-2 animate-pulse"></span>
                                    Reorder
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 border border-emerald-100 dark:border-emerald-800">
                                    Healthy
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <a href="{{ route('admin.inventory.edit', $item) }}" class="text-slate-400 hover:text-indigo-600 transition">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
