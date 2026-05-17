@extends('layouts.admin')

@section('title', 'Security Audit Logs')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Activity Audit</h1>
            <p class="text-slate-500 mt-2">Transparency and accountability for every action in the system.</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" placeholder="Search logs..." class="bg-white dark:bg-slate-800 border-none rounded-2xl pl-12 pr-6 py-3 text-sm focus:ring-2 ring-indigo-500 w-64 shadow-sm">
            </div>
            <a href="{{ route('admin.activity-log', array_merge(request()->query(), ['export' => 'csv'])) }}" class="bg-slate-900 dark:bg-slate-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:opacity-90 transition flex items-center gap-2 shadow-lg">
                <i class="fa-solid fa-file-export"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[32px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Logs</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($logs->total()) }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[32px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest mb-1">Created Actions</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">{{ $logs->where('action', 'like', '%created%')->count() }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[32px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-1">Updated Actions</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">{{ $logs->where('action', 'like', '%updated%')->count() }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-6 rounded-[32px] border border-slate-100 dark:border-slate-700 shadow-sm">
            <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest mb-1">Deleted Actions</p>
            <h4 class="text-3xl font-black text-slate-800 dark:text-white">{{ $logs->where('action', 'like', '%deleted%')->count() }}</h4>
        </div>
    </div>

    <!-- Main Table -->
    <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/50 dark:bg-slate-900/50">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Timestamp</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Actor</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Event</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Subject</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Origin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition group">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $log->created_at->format('H:i:s') }}</div>
                            <div class="text-[10px] text-slate-400 uppercase font-black tracking-tight">{{ $log->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center font-black text-sm">
                                    {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-black text-slate-800 dark:text-white">{{ $log->user->name ?? 'System' }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold">{{ $log->user->email ?? 'Automated Task' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            @php
                                $color = str_contains($log->action, 'deleted') ? 'rose' : 
                                        (str_contains($log->action, 'created') ? 'emerald' : 
                                        (str_contains($log->action, 'updated') ? 'amber' : 'indigo'));
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest 
                                bg-{{$color}}-50 dark:bg-{{$color}}-900/20 text-{{$color}}-600 dark:text-{{$color}}-400 border border-{{$color}}-100 dark:border-{{$color}}-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{$color}}-500 mr-2 animate-pulse"></span>
                                {{ str_replace('_', ' ', $log->action) }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            @if($log->subject_type)
                                <div class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ class_basename($log->subject_type) }}</div>
                                <div class="text-[10px] text-slate-400 font-black">ID #{{ $log->subject_id }}</div>
                            @else
                                <span class="text-slate-300">N/A</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="text-[10px] font-mono text-slate-400 bg-slate-50 dark:bg-slate-900 px-3 py-1.5 rounded-lg inline-block">
                                {{ $log->ip_address }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-slate-400 font-bold">No activity recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
