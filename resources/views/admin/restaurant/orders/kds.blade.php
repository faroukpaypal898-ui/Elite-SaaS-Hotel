@extends('layouts.admin')

@section('title', 'Kitchen Display System')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-black text-slate-800 dark:text-white">Kitchen Display System</h3>
        <p class="text-slate-500 text-sm">Active orders being prepared</p>
    </div>
    <div class="text-slate-400 font-bold text-sm">
        <i class="fa-solid fa-clock mr-2"></i> {{ now()->format('H:i') }}
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($orders as $order)
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border-l-8 {{ $order->status == 'pending' ? 'border-amber-400' : 'border-indigo-500' }} overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-start">
            <div>
                <h4 class="font-black text-xl text-slate-800 dark:text-white">#{{ $order->id }}</h4>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $order->restaurant->name }}</p>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-indigo-600 block">{{ $order->type == 'room' ? 'ROOM SERVICE' : 'TABLE ' . ($order->table_number ?? 'N/A') }}</span>
                <span class="text-[10px] text-slate-400">{{ $order->created_at->diffForHumans() }}</span>
            </div>
        </div>
        <div class="p-6 flex-grow">
            <ul class="space-y-4">
                @foreach($order->items as $item)
                <li class="flex justify-between items-start">
                    <div class="flex-grow">
                        <div class="flex items-center">
                            <span class="w-6 h-6 rounded-lg bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-xs font-black mr-3">{{ $item->quantity }}x</span>
                            <span class="text-sm font-bold text-slate-800 dark:text-white">{{ $item->menuItem->name }}</span>
                        </div>
                        @if($item->notes)
                        <p class="text-[10px] text-rose-500 font-bold ml-9 mt-1 italic"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $item->notes }}</p>
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        <div class="p-4 bg-slate-50 dark:bg-slate-700/30 border-t border-slate-50 dark:border-slate-700 grid grid-cols-2 gap-2">
            @if($order->status == 'pending')
            <form action="{{ route('admin.restaurant.orders.status.update', $order) }}" method="POST" class="col-span-2">
                @csrf
                <input type="hidden" name="status" value="preparing">
                <button type="submit" class="w-full bg-indigo-600 text-white font-black py-3 rounded-2xl text-xs uppercase tracking-widest hover:bg-indigo-700 transition">
                    Start Cooking
                </button>
            </form>
            @else
            <form action="{{ route('admin.restaurant.orders.status.update', $order) }}" method="POST" class="col-span-2">
                @csrf
                <input type="hidden" name="status" value="ready">
                <button type="submit" class="w-full bg-emerald-500 text-white font-black py-3 rounded-2xl text-xs uppercase tracking-widest hover:bg-emerald-600 transition">
                    Mark as Ready
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>

@if($orders->isEmpty())
<div class="flex flex-col items-center justify-center py-40">
    <div class="w-24 h-24 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-6">
        <i class="fa-solid fa-check text-4xl text-emerald-500"></i>
    </div>
    <h4 class="text-xl font-black text-slate-800 dark:text-white mb-2">Kitchen is Clear!</h4>
    <p class="text-slate-500 text-sm">No active orders at the moment.</p>
</div>
@endif

<meta http-equiv="refresh" content="30">
@endsection
