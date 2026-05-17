@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Facilities & Assets Division</p>
            <h1 class="text-2xl font-bold text-slate-800">Engineering Command Dashboard</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold border border-blue-200">Facility Stable</span>
            <span class="text-slate-400 text-sm italic">{{ now()->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Engineering Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-50 rounded-xl">
                    <i class="fa-solid fa-wrench text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Open Tickets</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $openTickets }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-emerald-50 rounded-xl">
                    <i class="fa-solid fa-check-double text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Resolved (Today)</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $resolvedToday }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-amber-50 rounded-xl">
                    <i class="fa-solid fa-bed text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Rooms in Maint.</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $maintenanceRoomsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-cyan-50 rounded-xl">
                    <i class="fa-solid fa-bolt text-cyan-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Energy usage</p>
                    <h3 class="text-2xl font-bold text-slate-800">85% <span class="text-[10px] text-slate-400 font-normal underline">Opt</span></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Maintenance Work Orders -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Critical Work Orders</h3>
                <button class="text-primary text-sm font-bold hover:underline">New Request</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Asset / Location</th>
                            <th class="px-6 py-4">Issue</th>
                            <th class="px-6 py-4">Priority</th>
                            <th class="px-6 py-4 text-right">Assignee</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($criticalTasks as $task)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 text-sm">{{ $task->title }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $task->description ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-red-100 text-red-700 text-[10px] font-bold rounded uppercase">{{ $task->priority }}</span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm text-slate-600">
                                @php
                                    $assignee = $task->assigned_to ? \App\Models\User::find($task->assigned_to) : null;
                                @endphp
                                {{ $assignee ? $assignee->name : 'Unassigned' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400 text-sm">
                                <i class="fa-solid fa-check-circle text-2xl mb-2 opacity-50 block"></i>
                                No critical work orders pending.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Preventive Maintenance -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-slate-400"></i>
                Preventive Maintenance
            </h3>
            <div class="space-y-4">
                @forelse($preventiveMaintenances as $pm)
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <p class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-1">{{ $pm->title }}</p>
                    <p class="text-[10px] text-slate-500 mb-3 italic text-xs font-bold uppercase tracking-wider">
                        Scheduled for {{ \Carbon\Carbon::parse($pm->scheduled_date)->format('M d, Y') }}
                    </p>
                    <div class="flex justify-between items-center">
                        @if($pm->assigned_contractor)
                            <span class="text-[10px] text-primary font-bold">Assigned: {{ $pm->assigned_contractor }}</span>
                            <i class="fa-solid fa-circle-info text-slate-300"></i>
                        @else
                            <span class="text-[10px] text-slate-400 font-bold">Unassigned</span>
                            <i class="fa-solid fa-circle-exclamation text-amber-400"></i>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center p-4 text-slate-400 text-sm">
                    No preventive maintenance scheduled.
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wider">System Health</h3>
                <div class="space-y-3">
                    @forelse($systemHealthLogs as $log)
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-600">{{ $log->system_name }}</span>
                        <span class="text-{{ $log->status_color }}-600 font-bold">{{ $log->status }}</span>
                    </div>
                    @empty
                    <div class="text-center text-slate-400 text-xs">
                        No health logs available.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
