@extends('layouts.superadmin')

@section('title', 'All Support Requests')
@section('page_title', 'Platform Helpdesk')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Centralized Support</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Manage all tenant inquiries and platform issues from one place.</p>
    </div>
    
    @include('partials.search-bar', ['placeholder' => 'Search tickets...'])
</div>

{{-- KPI Summary for Tickets --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Open</span>
            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-500">
                <i class="fa-solid fa-envelope-open text-sm"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $tickets->where('status', 'open')->count() }}</div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pending Reply</span>
            <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-500">
                <i class="fa-solid fa-clock text-sm"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $tickets->where('status', 'pending')->count() }}</div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Closed Today</span>
            <div class="w-8 h-8 rounded-lg bg-slate-50 dark:bg-slate-700/50 flex items-center justify-center text-slate-400">
                <i class="fa-solid fa-check-double text-sm"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $tickets->where('status', 'closed')->count() }}</div>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Ticket #</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Tenant / Hotel</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Subject</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Priority</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($tickets as $ticket)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <span class="text-xs font-mono font-bold text-indigo-600 uppercase">{{ $ticket->ticket_number }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $ticket->hotel->name ?? 'Platform Level' }}</div>
                        <div class="text-[10px] text-slate-400 font-semibold uppercase">{{ $ticket->user->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $ticket->subject }}</div>
                        <div class="text-[10px] text-slate-400 uppercase tracking-widest">{{ $ticket->category }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @php $pColors = ['low' => 'slate', 'medium' => 'amber', 'high' => 'rose']; $pColor = $pColors[$ticket->priority] ?? 'slate'; @endphp
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-{{ $pColor }}-50 dark:bg-{{ $pColor }}-900/20 text-{{ $pColor }}-600 dark:text-{{ $pColor }}-400 uppercase">
                            {{ $ticket->priority }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @php $sColors = ['open' => 'emerald', 'pending' => 'amber', 'closed' => 'slate']; $sColor = $sColors[$ticket->status] ?? 'slate'; @endphp
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-{{ $sColor }}-50 dark:bg-{{ $sColor }}-900/20 text-{{ $sColor }}-600 dark:text-{{ $sColor }}-400 uppercase">
                            {{ $ticket->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('superadmin.support.show', $ticket) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-indigo-600 dark:bg-slate-700 dark:hover:bg-indigo-600 text-slate-600 hover:text-white dark:text-slate-300 transition-all rounded-lg text-[10px] font-black uppercase tracking-widest">
                            Manage
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-20 text-center text-slate-400 italic">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tickets->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
        {{ $tickets->links() }}
    </div>
    @endif
</div>
@endsection
