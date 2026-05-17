@extends('layouts.admin')

@section('title', 'Restaurant Orders')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-black text-slate-800 dark:text-white">Restaurant Orders</h3>
        <p class="text-slate-500 text-sm">Monitor and manage all food & beverage orders</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.restaurant.orders.kds') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition flex items-center">
            <i class="fa-solid fa-desktop mr-2"></i> KDS View
        </a>
        <a href="{{ route('admin.restaurant.orders.create') }}" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl text-sm font-bold transition flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> New Order
        </a>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50">
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Order ID</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Restaurant</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Type / Detail</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Amount</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Status</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Payment</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @foreach($orders as $order)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-white">#{{ $order->id }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $order->restaurant->name }}</td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-tight">{{ $order->type }}</p>
                        @if($order->type == 'room')
                            <p class="text-[10px] text-indigo-600 font-bold">Room: {{ $order->booking->variant->room->room_number ?? 'N/A' }}</p>
                        @else
                            <p class="text-[10px] text-slate-500">Table: {{ $order->table_number ?? 'N/A' }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-black text-slate-800 dark:text-white">${{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-50 text-amber-600',
                                'preparing' => 'bg-indigo-50 text-indigo-600',
                                'ready' => 'bg-blue-50 text-blue-600',
                                'delivered' => 'bg-emerald-50 text-emerald-600',
                                'cancelled' => 'bg-rose-50 text-rose-600',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $statusColors[$order->status] }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-[10px] font-bold uppercase {{ $order->payment_status == 'paid' ? 'text-emerald-600' : ($order->payment_status == 'charged_to_room' ? 'text-indigo-600' : 'text-slate-400') }}">
                            {{ str_replace('_', ' ', $order->payment_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <form action="{{ route('admin.restaurant.orders.status.update', $order) }}" method="POST">
                                @csrf
                                <select onchange="this.form.submit()" name="status" class="bg-slate-50 dark:bg-slate-900 border-none rounded-lg text-[10px] font-bold py-1 pr-8">
                                    @foreach(['pending', 'preparing', 'ready', 'delivered', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $order->status == $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
        {{ $orders->links() }}
    </div>
</div>
@endsection
