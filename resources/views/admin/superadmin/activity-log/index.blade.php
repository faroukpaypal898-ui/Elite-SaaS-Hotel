@extends('layouts.superadmin')

@section('title', 'Network Activity Audit')
@section('page_title', 'Security & Accountability')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div>
        <h1 class="text-3xl font-black text-slate-800 dark:text-white uppercase tracking-tighter">Global Audit Log</h1>
        <p class="text-sm text-slate-500 mt-1">Real-time oversight of every critical action across the entire multi-tenant network.</p>
    </div>
    
    @include('partials.search-bar', ['placeholder' => 'Search by User, Action, or Hotel...'])
</div>

{{-- 🔍 Advanced Filters --}}
<div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 mb-8">
    <form method="GET" action="{{ route('superadmin.activity-log') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Hotel / Instance</label>
            <select name="hotel_id" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all text-xs font-bold">
                <option value="">All Hotels</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}" {{ request('hotel_id') == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Date From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all text-xs font-bold">
        </div>
        <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Date To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all text-xs font-bold">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg transition">
                Apply Filters
            </button>
            <a href="{{ route('superadmin.activity-log') }}" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl font-bold transition hover:bg-slate-200 dark:hover:bg-slate-600">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>
    </form>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Timestamp</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">User / Instance</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Event Action</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Details</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Metadata</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $log->created_at->format('M d, Y') }}</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ $log->created_at->format('H:i:s') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-black text-slate-800 dark:text-white">{{ $log->user?->name ?? 'System' }}</span>
                            @if($log->hotel)
                                <span class="text-[10px] font-black uppercase text-indigo-500 tracking-widest mt-0.5">
                                    <i class="fa-solid fa-hotel text-[8px]"></i> {{ $log->hotel->name }}
                                </span>
                            @else
                                <span class="text-[10px] font-black uppercase text-rose-500 tracking-widest mt-0.5">PLATFORM ADMIN</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $badgeColor = match(true) {
                                str_contains($log->action, 'delete') => 'bg-rose-50 text-rose-600 border-rose-200',
                                str_contains($log->action, 'create') => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                str_contains($log->action, 'update') => 'bg-amber-50 text-amber-600 border-amber-200',
                                str_contains($log->action, 'impersonate') => 'bg-indigo-50 text-indigo-600 border-indigo-200',
                                default => 'bg-slate-50 text-slate-600 border-slate-200'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-lg border {{ $badgeColor }} text-[10px] font-black uppercase tracking-widest">
                            {{ str_replace('_', ' ', $log->action) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($log->subject_type)
                            <div class="text-[10px] font-medium text-slate-500 line-clamp-1">
                                {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                            </div>
                        @else
                            <span class="text-xs text-slate-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="group relative">
                                <button class="p-2 bg-slate-50 dark:bg-slate-700 rounded-lg hover:bg-slate-100 transition">
                                    <i class="fa-solid fa-magnifying-glass-chart text-xs text-slate-400 group-hover:text-indigo-600"></i>
                                </button>
                                {{-- Tooltip with JSON properties --}}
                                <div class="hidden group-hover:block absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-64 p-3 bg-slate-900 text-white rounded-xl text-[10px] z-50 shadow-2xl overflow-hidden font-mono">
                                    <pre class="whitespace-pre-wrap">{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>
                            <div class="text-[10px] font-mono text-slate-400">
                                {{ $log->ip_address }}
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-20 py-20 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-700 rounded-full flex items-center justify-center text-slate-300">
                                <i class="fa-solid fa-file-shield text-2xl"></i>
                            </div>
                            <p class="text-slate-400 font-medium">No activity logs match your filters.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
