@extends('layouts.admin')

@section('title', 'Concierge Services - ' . ($current_hotel->name ?? 'Hotel'))
@section('page_title', 'Concierge Services')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            <i class="fa-solid fa-bell-concierge text-primary"></i> Concierge Services
        </h2>
        <a href="{{ route('admin.concierge.create') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition shadow-sm font-semibold flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> New Request
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        @foreach($stats as $label => $value)
        <div class="bg-white dark:bg-slate-800 rounded-xl p-4 shadow-sm border border-slate-100 dark:border-slate-700">
            <p class="text-xs text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider mb-1">{{ str_replace('_', ' ', $label) }}</p>
            <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $value }}</p>
        </div>
        @endforeach
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs uppercase text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Requested By</th>
                        <th class="p-4">Created</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($requests as $req)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <td class="p-4 font-mono text-xs">#{{ $req->id }}</td>
                        <td class="p-4 font-semibold text-slate-800 dark:text-white">{{ $req->title }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-{{ $req->statusBadgeColor() }}-100 text-{{ $req->statusBadgeColor() }}-700 dark:bg-{{ $req->statusBadgeColor() }}-900/30 dark:text-{{ $req->statusBadgeColor() }}-400">
                                {{ str_replace('_', ' ', $req->status) }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-{{ $req->priorityBadgeColor() }}-100 text-{{ $req->priorityBadgeColor() }}-700 dark:bg-{{ $req->priorityBadgeColor() }}-900/30 dark:text-{{ $req->priorityBadgeColor() }}-400">
                                {{ $req->priority }}
                            </span>
                        </td>
                        <td class="p-4">{{ $req->requester->name ?? 'System' }}</td>
                        <td class="p-4">{{ $req->created_at->format('M d, Y') }}</td>
                        <td class="p-4 text-right">
                            <a href="{{ route('admin.concierge.show', $req->id) }}" class="p-2 text-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-500 dark:text-slate-400">
                            <i class="fa-solid fa-inbox text-4xl mb-3 opacity-50 block"></i>
                            No requests found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requests->hasPages())
        <div class="p-4 border-t border-slate-100 dark:border-slate-700">
            {{ $requests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection