@extends('layouts.superadmin')

@section('title', 'System Broadcasts')
@section('page_title', 'Universal Communications')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white">Broadcast Manager</h1>
            <p class="text-sm text-slate-500 mt-0.5">Manage platform-wide banners and priority announcements.</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => 'Search broadcasts...'])
    </div>
    <a href="{{ route('superadmin.broadcasts.create') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 dark:shadow-none transition-all flex items-center gap-2">
        <i class="fa-solid fa-plus"></i>
        New Broadcast
    </a>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Message Content</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Type</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Scheduling</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($broadcasts as $broadcast)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <span class="flex h-2.5 w-2.5 rounded-full {{ $broadcast->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></span>
                            <span class="text-xs font-bold uppercase {{ $broadcast->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ $broadcast->is_active ? 'Active' : 'Draft' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="max-w-md">
                            <h4 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider">{{ $broadcast->title }}</h4>
                            <p class="text-xs text-slate-500 line-clamp-1 mt-1">{!! strip_tags($broadcast->message) !!}</p>
                            @if($broadcast->link_url)
                            <div class="mt-2 text-[10px] inline-flex items-center gap-1.5 px-2 py-0.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-md font-bold uppercase tracking-widest">
                                <i class="fa-solid fa-link"></i> {{ $broadcast->link_label ?? 'Action Link' }}
                            </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest
                            @if($broadcast->type === 'danger') bg-rose-50 text-rose-600
                            @elseif($broadcast->type === 'warning') bg-amber-50 text-amber-600
                            @elseif($broadcast->type === 'success') bg-emerald-50 text-emerald-600
                            @else bg-indigo-50 text-indigo-600 @endif">
                            {{ $broadcast->type }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($broadcast->starts_at)
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Starts</div>
                        <div class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $broadcast->starts_at->format('M d, Y') }}</div>
                        @else
                        <span class="text-xs text-slate-400">Immediate</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2 text-right">
                            <a href="{{ route('superadmin.broadcasts.edit', $broadcast) }}" class="p-2 text-slate-400 hover:text-indigo-600 transition">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('superadmin.broadcasts.destroy', $broadcast) }}" method="POST" onsubmit="return confirm('Delete this broadcast?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-700 rounded-full flex items-center justify-center text-slate-300">
                                <i class="fa-solid fa-tower-broadcast text-2xl"></i>
                            </div>
                            <p class="text-slate-400 font-medium">No system broadcasts found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($broadcasts->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
        {{ $broadcasts->links() }}
    </div>
    @endif
</div>
@endsection
