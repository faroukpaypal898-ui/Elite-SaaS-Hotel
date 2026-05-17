@extends('layouts.admin')

@section('title', __('channels.channel_manager'))

@section('content')
<div x-data="{ showModal: false }" class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ __('channels.channel_manager') }}</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 max-w-2xl leading-relaxed">{{ __('channels.channel_manager_desc') }}</p>
        </div>
        <button @click="showModal = true" class="bg-primary hover:bg-black text-white px-8 py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition-all shadow-xl shadow-primary/20 flex items-center gap-3 hover:scale-105 active:scale-95">
            <i class="fa-solid fa-plus"></i>
            {{ __('channels.add_channel') }}
        </button>
    </div>

    @if(session('success'))
        <div class="p-5 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 text-sm flex justify-between items-center animate-in slide-in-from-top-2 duration-300">
            <div class="flex items-center gap-4 font-bold">
                <div class="w-8 h-8 bg-emerald-500 text-white rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-check"></i>
                </div>
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Channel Status Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @forelse($connections as $conn)
        <div class="bg-white dark:bg-slate-800 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden flex flex-col hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500">
            <div class="p-8 flex-1">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl shadow-inner
                            @if($conn->channel === 'booking_com') bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400
                            @elseif($conn->channel === 'expedia') bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400
                            @else bg-rose-50 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400 @endif">
                            @if($conn->channel === 'booking_com')
                                <i class="fa-solid fa-bed"></i>
                            @elseif($conn->channel === 'expedia')
                                <i class="fa-solid fa-plane"></i>
                            @else
                                <i class="fa-solid fa-house-chimney"></i>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-900 dark:text-white capitalize tracking-tight">
                                {{ str_replace('_', '.', $conn->channel) }}
                            </h3>
                            <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-1.5 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                {{ __('channels.last_sync') }}: {{ $conn->last_sync_at ? $conn->last_sync_at->diffForHumans() : __('channels.never') }}
                            </p>
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest
                        @if($conn->status === 'active') bg-emerald-500 text-white
                        @elseif($conn->status === 'error') bg-rose-500 text-white
                        @else bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300 @endif">
                        {{ $conn->status }}
                    </span>
                </div>

                @if($conn->status === 'error')
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800/50 flex items-start gap-4">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500 mt-0.5 text-lg"></i>
                    <p class="text-xs text-rose-800 dark:text-rose-300 font-bold leading-relaxed">
                        {{ __('channels.circuit_breaker_open', ['count' => $conn->circuit_failures]) }}
                        {{ __('channels.automatic_retry') }}
                    </p>
                </div>
                @endif
            </div>

            <div class="px-8 py-6 bg-slate-50/80 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700 flex gap-4">
                <form action="{{ route('admin.channels.sync', $conn) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-white dark:bg-slate-800 hover:bg-black hover:text-white dark:hover:bg-primary border border-slate-200 dark:border-slate-700 py-3 rounded-xl text-[11px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200 transition-all shadow-sm flex items-center justify-center gap-3 active:scale-95">
                        <i class="fa-solid fa-rotate text-[10px]"></i>
                        {{ __('channels.sync_now') }}
                    </button>
                </form>
                <form action="{{ route('admin.channels.destroy', $conn) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-3.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl hover:bg-rose-500 hover:text-white transition-all active:scale-95" onclick="return confirm('{{ __('channels.disconnect_confirm') }}')">
                        <i class="fa-solid fa-link-slash"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full py-24 bg-white dark:bg-slate-800 rounded-[3rem] border-2 border-dashed border-slate-200 dark:border-slate-700 flex flex-col items-center justify-center text-center px-8 shadow-sm">
            <div class="w-24 h-24 bg-slate-50 dark:bg-slate-900/50 rounded-full flex items-center justify-center mb-8 border border-slate-100 dark:border-slate-700">
                <i class="fa-solid fa-globe text-5xl text-slate-300"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-3 tracking-tight">{{ __('channels.no_channels_connected') }}</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm max-w-lg mb-10 leading-relaxed">
                {{ __('channels.no_channels_desc') }}
            </p>
            <button @click="showModal = true" class="bg-primary hover:bg-black text-white px-10 py-5 rounded-2xl text-xs font-black uppercase tracking-widest transition-all shadow-xl shadow-primary/20 hover:scale-105 active:scale-95">
                {{ __('channels.connect_first_channel') }}
            </button>
        </div>
        @endforelse
    </div>

    {{-- Summary Stats --}}
    @if($connections->count() > 0)
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 flex items-center justify-between">
            <h6 class="text-sm font-black uppercase tracking-widest text-slate-900 dark:text-white">{{ __('channels.integration_health') }}</h6>
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('channels.live_status') }}</span>
            </div>
        </div>
        <div class="p-10 grid grid-cols-2 md:grid-cols-4 gap-y-12 md:gap-y-0 divide-x divide-slate-100 dark:divide-slate-700 rtl:divide-x-reverse">
            <div class="text-center group">
                <p class="text-4xl font-black text-emerald-500 mb-2 group-hover:scale-110 transition-transform">{{ $connections->where('status', 'active')->count() }}</p>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('channels.active') }}</p>
            </div>
            <div class="text-center group px-4">
                <p class="text-4xl font-black text-rose-500 mb-2 group-hover:scale-110 transition-transform">{{ $connections->where('status', 'error')->count() }}</p>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('channels.faulty') }}</p>
            </div>
            <div class="text-center group px-4">
                <p class="text-4xl font-black text-amber-500 mb-2 group-hover:scale-110 transition-transform">{{ $connections->sum('circuit_failures') }}</p>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('channels.total_drops') }}</p>
            </div>
            <div class="text-center group">
                <p class="text-4xl font-black text-indigo-500 mb-2 group-hover:scale-110 transition-transform">{{ $connections->whereNotNull('last_sync_at')->count() }}</p>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('channels.total_synced') }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Add Channel Modal --}}
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[60] overflow-y-auto" style="display: none;">
        
        <div class="flex items-center justify-center min-h-screen px-4">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>

            {{-- Modal Content --}}
            <div class="relative bg-white dark:bg-slate-800 w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200 border border-slate-200 dark:border-slate-700">
                <form action="{{ route('admin.channels.store') }}" method="POST">
                    @csrf
                    <div class="p-8 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/50">
                        <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('channels.connect_ota_channel') }}</h3>
                        <button type="button" @click="showModal = false" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            <i class="fa-solid fa-xmark text-xl text-slate-400"></i>
                        </button>
                    </div>
                    <div class="p-10 space-y-8">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('channels.target_channel') }}</label>
                            <select name="channel" class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 rounded-2xl px-5 py-4 text-sm text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition appearance-none font-bold" required>
                                <option value="" class="dark:bg-slate-900">{{ __('channels.select_channel') }}</option>
                                <option value="booking_com" class="dark:bg-slate-900">Booking.com</option>
                                <option value="expedia" class="dark:bg-slate-900">Expedia</option>
                                <option value="airbnb" class="dark:bg-slate-900">Airbnb</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('channels.api_key') }}</label>
                            <input type="text" name="api_key" class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 rounded-2xl px-5 py-4 text-sm text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition font-bold" placeholder="{{ __('channels.api_key_placeholder') }}" required>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('channels.property_id') }}</label>
                            <input type="text" name="property_id" class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 rounded-2xl px-5 py-4 text-sm text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition font-bold" placeholder="{{ __('channels.property_id_hint') }}">
                        </div>
                    </div>
                    <div class="p-8 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700 flex gap-4">
                        <button type="button" @click="showModal = false" class="flex-1 px-6 py-4 bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-600 dark:text-slate-400 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-100 transition-all">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" class="flex-1 px-6 py-4 bg-primary hover:bg-black text-white rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-xl shadow-primary/20 active:scale-95">
                            {{ __('channels.connect_now') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
