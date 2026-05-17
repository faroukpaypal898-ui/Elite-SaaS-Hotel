@extends('layouts.admin')

@section('title', 'Maintenance Control - ' . ($current_hotel->name ?? 'Hotel'))
@section('page_title', 'Maintenance')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <h2 class="text-3xl font-black text-slate-800 dark:text-white flex items-center gap-3">
        <i class="fa-solid fa-screwdriver-wrench text-primary"></i> Maintenance Center
    </h2>
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.maintenance.create') }}" class="px-6 py-3 bg-primary text-white rounded-2xl hover:bg-primary-hover transition shadow-lg shadow-primary/20 font-black uppercase tracking-widest text-xs flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Log New Ticket
        </a>
    </div>
</div>

<!-- Stats Dashboard -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    @foreach($stats as $label => $value)
    <div class="bg-white dark:bg-slate-800 rounded-[2rem] p-6 shadow-xl shadow-slate-200/40 dark:shadow-none border border-slate-100 dark:border-slate-700 transition-all hover:-translate-y-1">
        <div class="flex justify-between items-center mb-4">
            <div class="p-3 rounded-2xl 
                {{ $label === 'open' ? 'bg-amber-50 text-amber-500' : '' }}
                {{ $label === 'in_progress' ? 'bg-blue-50 text-blue-500' : '' }}
                {{ $label === 'resolved' ? 'bg-emerald-50 text-emerald-500' : '' }}
                {{ $label === 'urgent' ? 'bg-rose-50 text-rose-500' : '' }}
            ">
                <i class="fa-solid 
                    {{ $label === 'open' ? 'fa-door-open' : '' }}
                    {{ $label === 'in_progress' ? 'fa-spinner' : '' }}
                    {{ $label === 'resolved' ? 'fa-check-double' : '' }}
                    {{ $label === 'urgent' ? 'fa-bolt' : '' }}
                "></i>
            </div>
            <span class="text-xs font-black uppercase tracking-widest text-slate-400">{{ str_replace('_', ' ', $label) }}</span>
        </div>
        <p class="text-3xl font-black text-slate-900 dark:text-white">{{ $value }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    <!-- Active Work Orders -->
    <div class="xl:col-span-2 space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/40 dark:shadow-none overflow-hidden">
            <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
                <h3 class="text-xl font-black text-slate-900 dark:text-white">Active Tickets</h3>
                <div class="flex gap-2">
                    <span class="px-3 py-1 bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 rounded-full text-[10px] font-black uppercase tracking-widest">Total: {{ $requests->total() }}</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black uppercase tracking-widest text-slate-400">
                        <tr>
                            <th class="px-8 py-5">Ticket Details</th>
                            <th class="px-8 py-5">Location</th>
                            <th class="px-8 py-5 text-center">Status</th>
                            <th class="px-8 py-5 text-right">Priority</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                        @forelse($requests as $req)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-900/30 transition-all cursor-pointer" onclick="window.location='{{ route('admin.maintenance.show', $req->id) }}'">
                            <td class="px-8 py-6">
                                <div class="font-black text-slate-800 dark:text-white mb-1">{{ $req->title }}</div>
                                <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Logged {{ $req->created_at->diffForHumans() }} by {{ $req->requester->name ?? 'System' }}</div>
                            </td>
                            <td class="px-8 py-6">
                                @if($req->room)
                                    <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 rounded-xl text-[10px] font-black uppercase tracking-widest">Room {{ $req->room->name }}</span>
                                @else
                                    <span class="px-3 py-1 bg-slate-100 dark:bg-slate-900 text-slate-500 rounded-xl text-[10px] font-black uppercase tracking-widest">General Area</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-{{ $req->statusBadgeColor() }}-100 text-{{ $req->statusBadgeColor() }}-700 dark:bg-{{ $req->statusBadgeColor() }}-900/30 dark:text-{{ $req->statusBadgeColor() }}-400 border border-{{ $req->statusBadgeColor() }}-200 dark:border-none">
                                    {{ str_replace('_', ' ', $req->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-{{ $req->priorityBadgeColor() }}-100 text-{{ $req->priorityBadgeColor() }}-700 dark:bg-{{ $req->priorityBadgeColor() }}-900/30 dark:text-{{ $req->priorityBadgeColor() }}-400">
                                    {{ $req->priority }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto text-slate-200 dark:text-slate-700 text-3xl mb-4">
                                    <i class="fa-solid fa-check-circle"></i>
                                </div>
                                <h4 class="text-lg font-black text-slate-900 dark:text-white mb-1">No Active Repairs</h4>
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">The facility is running smoothly.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
            <div class="p-8 bg-slate-50 dark:bg-slate-900/50">
                {{ $requests->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Sidebar: Assigned Technicians & Alerts -->
    <div class="space-y-8">
        <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/40 dark:shadow-none">
            <h3 class="text-xl font-black text-slate-900 dark:text-white mb-6">Staff Deployment</h3>
            <div class="space-y-4">
                @foreach($technicians as $tech)
                <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border border-slate-100 dark:border-slate-700/50">
                    <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center font-black uppercase shadow-lg shadow-primary/20">{{ substr($tech->name, 0, 2) }}</div>
                    <div class="flex-1">
                        <div class="text-sm font-black text-slate-800 dark:text-white">{{ $tech->name }}</div>
                        <div class="text-[9px] font-black uppercase tracking-widest text-emerald-500">Available</div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-black text-slate-400">{{ $tech->assignedRequests->where('status', 'in_progress')->count() }} Active</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-slate-900/20 overflow-hidden relative">
            <div class="relative z-10">
                <h4 class="text-xs font-black uppercase tracking-widest mb-6 opacity-60">System Health</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold uppercase tracking-widest">HVAC System</span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-400">98% OPT</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold uppercase tracking-widest">Water Pressure</span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-400">Stable</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold uppercase tracking-widest">Elevator 01</span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-rose-400">Warning</span>
                    </div>
                </div>
            </div>
            <i class="fa-solid fa-microchip absolute -bottom-8 -right-8 text-white/5 text-9xl"></i>
        </div>
    </div>
</div>
@endsection