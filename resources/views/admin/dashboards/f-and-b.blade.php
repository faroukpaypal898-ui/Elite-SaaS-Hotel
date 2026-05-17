@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Culinary & Service Division</p>
            <h1 class="text-2xl font-bold text-slate-800">F&B Operations Dashboard</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-bold border border-orange-200">Outlets Open</span>
            <span class="text-slate-400 text-sm italic">{{ now()->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Outlet Performance -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-orange-50 rounded-xl">
                    <i class="fa-solid fa-utensils text-orange-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Restaurant Covers</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $restaurantCovers }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-50 rounded-xl">
                    <i class="fa-solid fa-martini-glass text-indigo-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Revenue Today</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ number_format($fbRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 rounded-xl">
                    <i class="fa-solid fa-bell text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Room Service</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $roomServiceCount }} Orders</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-emerald-50 rounded-xl">
                    <i class="fa-solid fa-calendar-check text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Banquets Today</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $eventsToday->count() }} Events</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kitchen Status -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Active Kitchen KDS</h3>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Live Updates</span>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($activeOrders as $order)
                <div class="p-4 bg-slate-50 rounded-xl border-l-4 {{ $order->type == 'room_service' ? 'border-blue-500' : 'border-orange-500' }}">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-bold text-slate-800 text-sm">
                            {{ $order->type == 'room_service' ? 'Room ' . ($order->booking->room_id ?? 'IRD') : 'Table #' . $order->table_number }}
                        </h4>
                        <span class="text-[10px] font-bold {{ $order->type == 'room_service' ? 'text-blue-600' : 'text-orange-600' }}">
                            {{ $order->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <ul class="text-xs text-slate-600 space-y-1">
                        @foreach($order->items as $item)
                        <li>{{ $item->quantity }}x {{ $item->menuItem->name }} {{ $item->notes ? '(' . $item->notes . ')' : '' }}</li>
                        @endforeach
                    </ul>
                </div>
                @empty
                <div class="col-span-2 text-center text-slate-400 py-4">No active orders in KDS.</div>
                @endforelse
            </div>
        </div>

        <!-- F&B Inventory Alerts -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-wheat-awn text-amber-500"></i>
                Stock Watchlist
            </h3>
            <div class="space-y-4">
                @forelse($lowInventory as $item)
                    @php 
                        $isOut = $item->current_stock <= 0;
                        $colorClass = $isOut ? 'red' : 'amber';
                    @endphp
                    <div class="flex justify-between items-center p-3 bg-{{ $colorClass }}-50 rounded-lg border border-{{ $colorClass }}-100">
                        <span class="text-xs font-bold text-{{ $colorClass }}-800 uppercase tracking-wider">{{ $item->name }}</span>
                        <span class="px-2 py-1 bg-{{ $colorClass }}-200 text-{{ $colorClass }}-800 text-[10px] font-black rounded uppercase">
                            {{ $isOut ? 'Out of Stock' : 'Low: ' . $item->current_stock . ' ' . $item->unit }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-slate-400 text-xs py-2">All inventory levels normal.</div>
                @endforelse
            </div>

            <div class="mt-8">
                <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wider">Events for Today</h3>
                @forelse($eventsToday as $event)
                <div class="p-4 bg-indigo-50 rounded-xl border border-indigo-100 mb-3">
                    <p class="text-xs font-bold text-indigo-800">{{ \Carbon\Carbon::parse($event->due_at)->format('H:i') }} - {{ $event->title }}</p>
                    <p class="text-[10px] text-indigo-600 italic">{{ $event->description }}</p>
                </div>
                @empty
                <div class="text-center text-slate-400 text-xs py-2">No F&B events scheduled today.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
