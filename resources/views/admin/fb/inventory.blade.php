@extends('layouts.admin')

@section('title', __('fb.inventory_stock'))
@section('page_title', __('fb.inventory_stock'))

@section('content')
<div class="space-y-6">
    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">{{ __('fb.low_stock_alerts') }}</p>
            <h3 class="text-3xl font-black text-rose-600 dark:text-rose-400">{{ $inventory->where('current_stock', '<=', DB::raw('min_stock'))->count() }}</h3>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">{{ __('common.total') }} {{ __('common.items') }}</p>
            <h3 class="text-3xl font-black text-slate-900 dark:text-white">{{ $inventory->count() }}</h3>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">{{ __('Categories') }}</p>
            <h3 class="text-3xl font-black text-indigo-600 dark:text-indigo-400">{{ $inventory->pluck('category')->unique()->count() }}</h3>
        </div>
    </div>

    {{-- Inventory Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-lg font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ __('fb.inventory_stock') }}</h3>
            <a href="{{ route('admin.inventory.create') }}" class="px-5 py-2 bg-primary text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-primary-hover transition-all shadow-lg shadow-primary/20">
                <i class="fa-solid fa-plus mr-1"></i> {{ __('common.add_new') }}
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50">
                        <th class="px-8 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.item') }}</th>
                        <th class="px-8 py-4 text-start text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.category') }}</th>
                        <th class="px-8 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.stock') }}</th>
                        <th class="px-8 py-4 text-end text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($inventory as $item)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-all">
                        <td class="px-8 py-5">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $item->name }}</span>
                                <span class="text-[10px] text-slate-400 uppercase font-bold">{{ $item->sku }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[9px] font-black uppercase tracking-widest">
                                {{ $item->category }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-sm font-black {{ $item->current_stock <= $item->min_stock ? 'text-rose-600' : 'text-slate-700 dark:text-slate-300' }}">
                                    {{ number_format($item->current_stock, 1) }} {{ $item->unit }}
                                </span>
                                <div class="w-16 h-1 bg-slate-100 dark:bg-slate-700 rounded-full mt-1 overflow-hidden">
                                    <div class="h-full {{ $item->current_stock <= $item->min_stock ? 'bg-rose-500' : 'bg-emerald-500' }}" 
                                         style="width: {{ min(100, ($item->current_stock / ($item->min_stock * 2)) * 100) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-end">
                            @if($item->current_stock <= $item->min_stock)
                                <span class="px-3 py-1 rounded-lg bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 text-[9px] font-black uppercase tracking-widest border border-rose-100 dark:border-rose-800">
                                    {{ __('fb.out_of_stock
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-[9px] font-black uppercase tracking-widest border border-emerald-100 dark:border-emerald-800">
                                    {{ __('fb.in_stock') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fa-solid fa-boxes-stacked text-4xl text-slate-200 mb-4"></i>
                                <p class="text-slate-400 font-bold tracking-tight">No inventory items found for F&B.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse') }}
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
