@extends('layouts.admin')

@section('title', 'Purchase Orders Directory')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Procurement Logs</h1>
            <p class="text-slate-500 mt-2">Track external orders, restock events, and procurement status.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.inventory.index') }}" class="bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-500 px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:text-indigo-600 transition shadow-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> Back to Stock
            </a>
            <a href="{{ route('admin.inventory.purchase-orders.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-100 dark:shadow-none transition flex items-center gap-2">
                <i class="fa-solid fa-cart-plus"></i> New Order
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white dark:bg-slate-800 p-4 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm mb-8 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400">
                <span class="w-2 h-2 rounded-full bg-slate-200"></span> Draft
            </div>
            <div class="flex items-center gap-2 text-xs font-bold text-indigo-400">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Sent
            </div>
            <div class="flex items-center gap-2 text-xs font-bold text-emerald-400">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Received
            </div>
        </div>
        <div class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-300">Procurement Module v2.0</div>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 dark:bg-slate-900/50">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Order ID</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Supplier Details</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Amount</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Issued Date</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($orders as $order)
                    <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition group">
                        <td class="px-8 py-6">
                            <div class="text-sm font-black text-slate-800 dark:text-white">#PO-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase">Procurement Order</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-slate-100 dark:bg-slate-900 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-indigo-600 transition-colors">
                                    <i class="fa-solid fa-truck"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 dark:text-white">{{ $order->supplier->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $order->supplier->contact_person }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="text-lg font-black text-slate-800 dark:text-white">${{ number_format($order->total_amount, 2) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            @php
                                $statusMap = [
                                    'draft' => ['bg' => 'slate', 'label' => 'Draft'],
                                    'sent' => ['bg' => 'indigo', 'label' => 'Dispatched'],
                                    'received' => ['bg' => 'emerald', 'label' => 'Received'],
                                    'cancelled' => ['bg' => 'rose', 'label' => 'Cancelled'],
                                ];
                                $s = $statusMap[$order->status] ?? $statusMap['draft'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-{{$s['bg']}}-50 dark:bg-{{$s['bg']}}-900/20 text-{{$s['bg']}}-600 border border-{{$s['bg']}}-100 dark:border-{{$s['bg']}}-800">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-sm text-slate-500 font-medium">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                @if($order->status == 'sent')
                                <form action="{{ route('admin.inventory.purchase-orders.receive', $order) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition shadow-lg shadow-emerald-100 dark:shadow-none">
                                        Confirm Receipt
                                    </button>
                                </form>
                                @endif
                                <a href="#" class="p-2 text-slate-400 hover:text-indigo-600 transition">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center text-slate-400 font-bold">No purchase orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
