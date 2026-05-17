@extends('layouts.admin')

@section('page_title', 'Command Center')

@section('content')
<div class="space-y-8 animate-in fade-in duration-700">
    {{-- Operational Nerve Center Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Arrivals Card --}}
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-700 relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-slate-50 dark:text-slate-900/20 text-8xl transition-transform group-hover:scale-110 duration-500">
                <i class="fa-solid fa-plane-arrival"></i>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Today\'s Arrivals') }}</p>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter">{{ $stats['counts']['arrivals'] }}</h3>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.front-office.arrivals') }}" class="text-[9px] font-black text-indigo-500 uppercase tracking-widest hover:underline">
                        {{ __('View List') }} <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Departures Card --}}
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-700 relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-slate-50 dark:text-slate-900/20 text-8xl transition-transform group-hover:scale-110 duration-500">
                <i class="fa-solid fa-plane-departure"></i>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Today\'s Departures') }}</p>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter">{{ $stats['counts']['departures'] }}</h3>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.front-office.departures') }}" class="text-[9px] font-black text-indigo-500 uppercase tracking-widest hover:underline">
                        {{ __('View List') }} <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- In-House Card --}}
        <div class="bg-indigo-600 p-8 rounded-[2rem] shadow-xl shadow-indigo-500/20 relative overflow-hidden group text-white">
            <div class="absolute -right-4 -bottom-4 text-white/10 text-8xl transition-transform group-hover:scale-110 duration-500">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-indigo-200 uppercase tracking-[0.2em] mb-1">{{ __('In-House Guests') }}</p>
                <h3 class="text-4xl font-black tracking-tighter">{{ $stats['counts']['inHouse'] }}</h3>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.front-office.in-house') }}" class="text-[9px] font-black text-white/80 uppercase tracking-widest hover:underline">
                        {{ __('Manage Guests') }} <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Available Rooms Card --}}
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-700 relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-slate-50 dark:text-slate-900/20 text-8xl transition-transform group-hover:scale-110 duration-500">
                <i class="fa-solid fa-key"></i>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Available Rooms') }}</p>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter">{{ $stats['counts']['available'] }}</h3>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.front-office.room-status') }}" class="text-[9px] font-black text-indigo-500 uppercase tracking-widest hover:underline">
                        {{ __('Room Grid') }} <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left Column: Alerts & VIPs --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Operational Alerts Feed --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex justify-between items-center">
                    <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                        {{ __('Operational Alerts') }}
                    </h3>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">{{ count($stats['alerts']) }} Priority Items</span>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($stats['alerts'] as $alert)
                        <div class="flex items-center gap-4 p-5 rounded-2xl bg-{{ $alert['type'] == 'danger' ? 'rose' : ($alert['type'] == 'warning' ? 'amber' : 'indigo-50/50 dark:bg-slate-900/50 border border-{{ $alert['type'] == 'danger' ? 'rose' : ($alert['type'] == 'warning' ? 'amber' : 'indigo') }}-100/50 dark:border-slate-700">
                            <div class="w-10 h-10 rounded-xl bg-{{ $alert['type'] == 'danger' ? 'rose' : ($alert['type'] == 'warning' ? 'amber' : 'indigo') }}-500 text-white flex items-center justify-center text-lg shadow-lg">
                                <i class="fa-solid {{ $alert['icon'] }}"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ $alert['title'] }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $alert['message'] }}</p>
                            </div>
                            <div class="px-3 py-1 rounded-full bg-white dark:bg-slate-800 text-[8px] font-black uppercase tracking-widest text-slate-400 shadow-sm border border-slate-100 dark:border-slate-700">
                                {{ $alert['priority'] }}
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center">
                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center text-slate-300 mx-auto mb-4">
                                <i class="fa-solid fa-check-double text-2xl"></i>
                            </div>
                            <p class="text-slate-400 text-sm italic font-medium">All operations normal. No active alerts.</p>
                        </div>
                    @endforelse') }}
                </div>
            </div>

            {{-- VIP Arrivals Panel --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
                    <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-crown text-amber-500"></i>
                        {{ __('VIP Arrivals Today') }}
                    </h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($stats['vips'] as $vip)
                            <div class="flex items-center gap-4 p-5 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 group hover:border-amber-500/30 transition-all">
                                <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center text-xl shadow-lg shadow-amber-500/20">
                                    {{ substr($vip->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ $vip->user->name }}</h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="px-2 py-0.5 rounded-full bg-slate-900 text-[8px] font-black text-white uppercase tracking-widest">
                                            {{ $vip->user->loyalty_tier }}
                                        </span>
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">{{ $vip->booking_number }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 py-12 text-center text-slate-400 text-sm italic font-medium">
                                No VIP arrivals scheduled for today.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Occupancy & Quick Actions --}}
        <div class="space-y-8">
            {{-- Live Occupancy Gauge --}}
            <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white shadow-xl relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <p class="text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-6">{{ __('Live Occupancy') }}</p>
                    <div class="flex items-end gap-3 mb-8">
                        <h3 class="text-6xl font-black tracking-tighter">{{ round($stats['kpis']['occupancy']) }}%</h3>
                        <div class="mb-2">
                             <div class="w-24 h-2 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $stats['kpis']['occupancy'] }}%"></div>
                             </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-6 pt-6 border-t border-slate-800">
                        <div>
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">{{ __('Today\'s ADR') }}</p>
                            <p class="text-xl font-black">${{ number_format($stats['kpis']['adr'], 2) }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">{{ __('Expected Revenue') }}</p>
                            <p class="text-xl font-black">${{ number_format($stats['counts']['inHouse'] * $stats['kpis']['adr'], 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 p-10">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">{{ __('Quick Operational Actions') }}</h4>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.bookings.create') }}" class="flex flex-col items-center justify-center p-6 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 hover:border-indigo-500 transition group">
                        <i class="fa-solid fa-plus-circle text-2xl text-slate-300 group-hover:text-indigo-500 transition mb-3"></i>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('New Booking') }}</span>
                    </a>
                    <a href="{{ route('admin.front-office.room-status') }}" class="flex flex-col items-center justify-center p-6 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 hover:border-indigo-500 transition group">
                        <i class="fa-solid fa-door-open text-2xl text-slate-300 group-hover:text-indigo-500 transition mb-3"></i>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Room Status') }}</span>
                    </a>
                    <a href="{{ route('admin.front-office.in-house') }}" class="flex flex-col items-center justify-center p-6 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 hover:border-indigo-500 transition group">
                        <i class="fa-solid fa-file-invoice-dollar text-2xl text-slate-300 group-hover:text-indigo-500 transition mb-3"></i>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Manage Folios') }}</span>
                    </a>
                    <a href="{{ route('admin.analytics.index') }}" class="flex flex-col items-center justify-center p-6 rounded-3xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 hover:border-indigo-500 transition group">
                        <i class="fa-solid fa-chart-line text-2xl text-slate-300 group-hover:text-indigo-500 transition mb-3"></i>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Analytics') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
