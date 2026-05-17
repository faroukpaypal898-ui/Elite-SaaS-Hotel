@extends('layouts.superadmin')

@section('title', 'System Health')
@section('page_title', 'Platform Health Monitor')

@section('content')

{{-- Status Banner --}}
<div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-6 mb-8 text-white flex items-center justify-between shadow-lg">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
            <i class="fa-solid fa-heart-pulse text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-black tracking-tight">All Systems Operational</h1>
            <p class="text-emerald-100 text-sm font-medium mt-0.5">Last checked: {{ now()->format('M d, Y — H:i:s') }}</p>
        </div>
    </div>
    <a href="{{ request()->fullUrl() }}" class="px-5 py-2.5 bg-white/20 hover:bg-white/30 rounded-xl font-bold text-sm transition backdrop-blur-sm flex items-center gap-2">
        <i class="fa-solid fa-arrows-rotate"></i> Refresh
    </a>
</div>

{{-- Server & Runtime --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">PHP Version</span>
            <div class="w-8 h-8 rounded-lg bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center">
                <i class="fa-brands fa-php text-violet-500"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $phpVersion }}</div>
    </div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Laravel</span>
            <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center">
                <i class="fa-brands fa-laravel text-rose-500"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $laravelVersion }}</div>
    </div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Memory Usage</span>
            <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center">
                <i class="fa-solid fa-microchip text-amber-500 text-xs"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $memoryUsage }} MB</div>
        <div class="text-[10px] text-slate-400 mt-1 font-semibold">Peak: {{ $memoryPeak }} MB / Limit: {{ $memoryLimit }}</div>
    </div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Server</span>
            <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center">
                <i class="fa-solid fa-server text-indigo-500 text-xs"></i>
            </div>
        </div>
        <div class="text-sm font-black text-slate-800 dark:text-white truncate">{{ $serverSoftware }}</div>
    </div>
</div>

{{-- Database & Disk --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

    {{-- Database Health --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm p-6">
        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-database text-indigo-500"></i> Database Health
        </h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">Driver</span>
                <span class="text-sm font-black text-slate-800 dark:text-white uppercase">{{ $dbDriver }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">Size</span>
                <span class="text-sm font-black text-slate-800 dark:text-white">{{ $dbSizeMB }} MB</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">Tables</span>
                <span class="text-sm font-black text-slate-800 dark:text-white">{{ $tableCount }}</span>
            </div>
            <div class="border-t border-slate-100 dark:border-slate-700 pt-4 mt-4">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Record Distribution</p>
                @foreach($recordCounts as $label => $count)
                <div class="flex justify-between items-center py-1.5">
                    <span class="text-xs font-medium text-slate-500">{{ $label }}</span>
                    <span class="text-xs font-black text-slate-700 dark:text-slate-200">{{ number_format($count) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Disk Usage --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm p-6">
        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-hard-drive text-emerald-500"></i> Disk Usage
        </h3>
        <div class="flex items-center justify-center mb-6">
            <div class="relative w-40 h-40">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="42" stroke-width="12" fill="none" class="stroke-slate-100 dark:stroke-slate-700"></circle>
                    <circle cx="50" cy="50" r="42" stroke-width="12" fill="none"
                            stroke-dasharray="{{ $diskUsedPercent * 2.64 }} 264"
                            stroke-linecap="round"
                            class="{{ $diskUsedPercent > 85 ? 'stroke-rose-500' : ($diskUsedPercent > 60 ? 'stroke-amber-500' : 'stroke-emerald-500') }}">
                    </circle>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-2xl font-black text-slate-800 dark:text-white">{{ $diskUsedPercent }}%</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase">Used</span>
                </div>
            </div>
        </div>
        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="font-semibold text-slate-500">Free Space</span>
                <span class="font-black text-emerald-600">{{ $diskFreeGB }} GB</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="font-semibold text-slate-500">Total Capacity</span>
                <span class="font-black text-slate-700 dark:text-white">{{ $diskTotalGB }} GB</span>
            </div>
        </div>
    </div>

    {{-- Infrastructure Status --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm p-6">
        <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-plug text-amber-500"></i> Infrastructure
        </h3>
        <div class="space-y-4">
            {{-- Cache --}}
            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-2.5 rounded-full {{ $cacheWorks ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></div>
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-200">Cache</span>
                </div>
                <div class="text-right">
                    <span class="text-xs font-black uppercase {{ $cacheWorks ? 'text-emerald-600' : 'text-rose-600' }}">{{ $cacheWorks ? 'Active' : 'Error' }}</span>
                    <p class="text-[9px] text-slate-400 font-semibold uppercase">{{ $cacheDriver }}</p>
                </div>
            </div>

            {{-- Queue --}}
            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30">
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-2.5 rounded-full {{ $failedJobs === 0 ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' }}"></div>
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-200">Queue</span>
                </div>
                <div class="text-right">
                    <span class="text-xs font-black uppercase {{ $failedJobs === 0 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $failedJobs }} failed</span>
                    <p class="text-[9px] text-slate-400 font-semibold uppercase">{{ $queueDriver }}</p>
                </div>
            </div>

            {{-- Extensions --}}
            <div class="border-t border-slate-100 dark:border-slate-700 pt-4 mt-4">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">PHP Extensions</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($extensions as $ext => $loaded)
                    <div class="flex items-center gap-2 py-1">
                        <i class="fa-solid {{ $loaded ? 'fa-circle-check text-emerald-500' : 'fa-circle-xmark text-rose-500' }} text-xs"></i>
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $ext }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
