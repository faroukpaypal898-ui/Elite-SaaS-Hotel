@extends('layouts.admin')

@section('title', __('laundry.laundry_dashboard') . ' - ' . ($current_hotel->{{ __('name ?? \'Hotel\'))

@section(\'content\')') }}
<div class="p-8 bg-[#0f172a] min-h-screen text-slate-200">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div class="order-2 md:order-1 flex gap-4">
            <a href="{{ route('admin.laundry.create-batch') }}" class="px-6 py-2.5 bg-[#1e293b] border border-slate-700 text-white rounded-xl hover:bg-slate-800 transition shadow-sm font-bold flex items-center gap-2">
                <i class="fa-solid fa-truck-fast text-sky-400"></i> {{ __('laundry.dispatch_batch') }}
            </a>
            <a href="{{ route('admin.laundry.create') }}" class="px-6 py-2.5 bg-primary text-white rounded-xl hover:bg-primary-hover transition shadow-md font-bold flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> {{ __('laundry.internal_request') }}
            </a>
        </div>
        <div class="order-1 md:order-2 text-right">
            <h1 class="text-3xl font-black text-white flex items-center gap-4 justify-end">
                {{ __('laundry.laundry_dashboard') }}
                <span class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-shirt text-lg"></i>
                </span>
            </h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mt-1">{{ __('laundry.internal_operations') }}</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        @php
            $statConfigs = [
                'pending' => ['icon' => 'fa-clock', 'label' => __('laundry.pending')],
                'processing' => ['icon' => 'fa-spinner', 'label' => __('laundry.processing')],
                'delivered' => ['icon' => 'fa-check-double', 'label' => __('laundry.delivered')],
                'active_batches' => ['icon' => 'fa-truck-ramp-box', 'label' => __('laundry.active_batches')],
            ];
        @endphp

        @foreach($statConfigs as $key => $config)
        <div class="bg-[#1e293b] border border-slate-800 p-8 rounded-3xl shadow-sm group hover:border-primary/30 transition-all duration-300">
            <div class="flex justify-between items-start mb-6">
                <div class="w-12 h-12 bg-slate-900/50 rounded-2xl flex items-center justify-center text-xl text-slate-500 group-hover:text-primary transition-colors">
                    <i class="fa-solid {{ $config['icon'] }} {{ $key === 'processing' ? 'fa-spin-slow' : '' }}"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ $config['label'] }}</span>
            </div>
            <h3 class="text-4xl font-black text-white mb-1">{{ $stats[$key] }}</h3>
            <div class="w-8 h-1 bg-slate-800 rounded-full mt-4 overflow-hidden">
                <div class="h-full bg-primary/40 w-1/2"></div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
        <!-- Main Content -->
        <div class="xl:col-span-2 space-y-10">
            <!-- Outsourced Batches -->
            <div class="bg-[#1e293b] border border-slate-800 rounded-[2.5rem] overflow-hidden shadow-xl">
                <div class="p-8 border-b border-slate-800 flex justify-between items-center bg-[#1e293b]">
                    <h3 class="text-lg font-black text-white flex items-center gap-3">
                        <i class="fa-solid fa-truck text-primary"></i> {{ __('laundry.outsourced_commercial_batches') }}
                    </h3>
                    <a href="{{ route('admin.laundry.index') }}" class="text-xs font-black text-white hover:text-slate-300 uppercase tracking-widest transition-colors">
                        {{ __('housekeeping.view_all_tasks') }}
                    </a>
                </div>
                <div class="overflow-x-auto" dir="rtl">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-[#0f172a] text-[10px] font-black uppercase tracking-widest text-slate-500">
                            <tr>
                                <th class="p-6">{{ __('laundry.batch_id') }}</th>
                                <th class="p-6">{{ __('laundry.vendor') }}</th>
                                <th class="p-6 text-center">{{ __('laundry.status') }}</th>
                                <th class="p-6">{{ __('laundry.items_cost') }}</th>
                                <th class="p-6 text-left">{{ __('laundry.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse($activeBatches as $batch)
                            <tr class="hover:bg-slate-800/40 transition-colors group">
                                <td class="p-6 font-mono text-xs text-slate-500">#BT-{{ $batch->id }}</td>
                                <td class="p-6">
                                    <div class="font-bold text-white text-base mb-1">{{ $batch->metadata['vendor_name'] ?? 'N/A' }}</div>
                                    <div class="flex items-center gap-2 text-[10px] text-slate-500 font-bold uppercase tracking-widest justify-end">
                                        <i class="fa-solid fa-calendar-day text-primary/50"></i>
                                        {{ \Carbon\Carbon::parse($batch->metadata['expected_delivery'] ?? now())->format('M d, Y
                                    </div>
                                </td>
                                <td class="p-6 text-center">
                                    <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border
                                        @if($batch->status === 'dispatched') border-amber-500/20 bg-amber-500/5 text-amber-500
                                        @elseif($batch->status === 'received') border-emerald-500/20 bg-emerald-500/5 text-emerald-500
                                        @else border-blue-500/20 bg-blue-500/5 text-blue-500
                                        @endif">
                                        {{ __('laundry.' . $batch->status) }}
                                    </span>
                                </td>
                                <td class="p-6">
                                    <div class="font-black text-white text-lg">{{ number_format($batch->metadata['estimated_cost'] ?? 0, 2) }}</div>
                                    <div class="text-[10px] text-slate-500 font-bold">{{ $batch->metadata['item_count'] ?? 0 }} {{ __('laundry.items') }}</div>
                                </td>
                                <td class="p-6 text-left">
                                    <a href="{{ route('admin.laundry.show', $batch->id) }}" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-500 hover:text-white hover:bg-primary transition-all">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-20 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center space-y-6">
                                        <div class="w-24 h-24 bg-slate-800/30 rounded-[2rem] flex items-center justify-center text-5xl text-slate-500">
                                            <i class="fa-solid fa-truck-fast"></i>
                                        </div>
                                        <p class="text-sm font-black uppercase tracking-[0.2em] text-slate-400">{{ __('laundry.no_active_batches') }}</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse') }}
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Internal Requests -->
            <div class="bg-[#1e293b] border border-slate-800 rounded-[2.5rem] p-10 shadow-xl">
                <h3 class="text-xl font-black text-white mb-10 flex items-center gap-4">
                    <span class="w-12 h-12 bg-rose-500/10 rounded-2xl flex items-center justify-center text-rose-500">
                        <i class="fa-solid fa-bell-concierge"></i>
                    </span>
                    {{ __('laundry.internal_service_requests') }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" dir="rtl">
                    @forelse($recentRequests as $req)
                    <div class="p-8 bg-[#0f172a] rounded-3xl border border-slate-800 hover:border-primary/30 transition-all text-right group">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-2 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border
                                @if($req->status === 'open') border-amber-500/20 text-amber-500
                                @elseif($req->status === 'in_progress') border-blue-500/20 text-blue-500
                                @else border-emerald-500/20 text-emerald-500
                                @endif">
                                {{ __('laundry.' . $req->status) }}
                            </span>
                            <span class="text-[10px] text-slate-500 font-bold">#{{ $req->id }}</span>
                        </div>
                        <h4 class="text-lg font-black text-white mb-2 group-hover:text-primary transition-colors">{{ $req->title }}</h4>
                        <p class="text-xs text-slate-500 mb-8 leading-relaxed">{{ Str::limit($req->description, 80) }}</p>
                        
                        <div class="flex justify-between items-center pt-6 border-t border-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-black text-slate-500">
                                    {{ substr($req->requester->name ?? 'S', 0, 1) }}
                                </div>
                                <span class="text-[10px] font-bold text-slate-500">{{ $req->requester->name ?? 'System' }}</span>
                            </div>
                            <span class="text-[9px] font-black text-{{ $req->priorityBadgeColor() }}-500 uppercase tracking-widest">
                                {{ __('laundry.' . $req->priority) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-16 text-center opacity-20">
                        <i class="fa-solid fa-mug-hot text-5xl mb-4"></i>
                        <p class="text-xs font-black uppercase tracking-[0.2em]">{{ __('laundry.no_internal_requests</p>
                    </div>
                    @endforelse') }}
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-10">
            <!-- Efficiency Card -->
            <div class="bg-primary p-10 rounded-[3rem] shadow-2xl relative overflow-hidden text-right" dir="rtl">
                <i class="fa-solid fa-bolt-lightning absolute -right-6 -bottom-6 text-9xl text-white/10 rotate-12"></i>
                <div class="relative z-10">
                    <h3 class="text-xl font-black text-white mb-2 flex items-center gap-3">
                        <i class="fa-solid fa-chart-line"></i> {{ __('laundry.laundry_efficiency') }}
                    </h3>
                    <p class="text-white/70 text-xs leading-relaxed mb-10">{{ __('laundry.efficiency_tip') }}</p>
                    
                    <div class="bg-black/20 backdrop-blur-md rounded-3xl p-6 border border-white/10">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-[10px] font-black text-white/60 uppercase tracking-widest">{{ __('laundry.daily_target') }}</span>
                            <span class="text-2xl font-black text-white">{{ $efficiency }}%</span>
                        </div>
                        <div class="h-2 bg-white/20 rounded-full overflow-hidden p-0.5">
                            <div class="h-full bg-white rounded-full transition-all duration-1000 shadow-[0_0_15px_rgba(255,255,255,0.5)]" style="width: {{ $efficiency }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Alerts -->
            <div class="bg-[#1e293b] border border-slate-800 p-10 rounded-[3rem] shadow-xl text-right" dir="rtl">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest">{{ __('inventory.supply_alerts') }}</h3>
                    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                </div>
                <div class="space-y-6">
                    @forelse($lowInventory as $item)
                    <div class="flex items-center gap-5 p-5 bg-[#0f172a] rounded-2xl border border-slate-800 hover:border-primary/30 transition-all">
                        <div class="w-12 h-12 rounded-xl bg-rose-500/10 text-rose-500 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-black text-white mb-1">{{ $item->name }}</h4>
                            <div class="flex items-center gap-2 justify-end">
                                <span class="text-[10px] text-rose-500 font-bold uppercase tracking-widest">{{ $item->current_stock }} {{ $item->unit }} left</span>
                                <span class="w-1 h-1 rounded-full bg-slate-700"></span>
                                <span class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">{{ __('inventory.low_stock</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10 opacity-20">
                        <i class="fa-solid fa-check-circle text-5xl mb-4 text-emerald-500"></i>
                        <p class="text-[10px] font-black uppercase tracking-widest">{{ __('inventory.all_supplies_stocked') }}</p>
                    </div>
                    @endforelse') }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fa-spin-slow {
        animation: fa-spin 3s linear infinite;
    }
    @keyframes fa-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endsection