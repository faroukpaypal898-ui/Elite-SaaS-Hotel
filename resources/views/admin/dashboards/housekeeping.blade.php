@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Logistics & Rooms Division</p>
            <h1 class="text-2xl font-bold text-slate-800">Housekeeping Control Tower</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold border border-emerald-200">Staff Active</span>
            <span class="text-slate-400 text-sm italic">{{ now()->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Room Status Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-50 rounded-xl">
                    <i class="fa-solid fa-broom text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Dirty Rooms</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $dirtyRoomsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-emerald-50 rounded-xl">
                    <i class="fa-solid fa-sparkles text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Clean / Ready</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $cleanRoomsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-amber-50 rounded-xl">
                    <i class="fa-solid fa-wrench text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Maintenance</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $maintenanceCount }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-slate-50 rounded-xl">
                    <i class="fa-solid fa-ban text-slate-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Out of Order</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $outOfOrderCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Cleaning Tasks -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Priority Cleaning List</h3>
                <div class="flex gap-2">
                    <span class="px-2 py-1 bg-red-100 text-red-700 text-[10px] font-bold rounded uppercase tracking-wider">High Priority</span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Room</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Assigned To</th>
                            <th class="px-6 py-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($cleaningTasks as $task)
                        <tr>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $task->title }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $task->description ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                @php
                                    $assignee = $task->assigned_to ? \App\Models\User::find($task->assigned_to) : null;
                                @endphp
                                {{ $assignee ? $assignee->name : 'Unassigned' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="px-2 py-1 {{ $task->status === 'in_progress' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700' }} text-[10px] font-bold rounded uppercase tracking-wider">
                                    {{ str_replace('_', ' ', $task->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400 text-sm">
                                <i class="fa-solid fa-check-circle text-2xl mb-2 opacity-50 block"></i>
                                All cleaning tasks are completed!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Alerts -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-box text-blue-400"></i>
                Linen & Supply Alerts
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-orange-50 rounded-xl border border-orange-100">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-orange-800 uppercase tracking-wider">King Bed Sheets</span>
                        <span class="text-[10px] font-bold text-orange-600">CRITICAL: 12%</span>
                    </div>
                    <div class="w-full h-1.5 bg-orange-200 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-600" style="width: 12%"></div>
                    </div>
                </div>
                <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Bath Towels</span>
                        <span class="text-[10px] font-bold text-emerald-600">OK: 85%</span>
                    </div>
                    <div class="w-full h-1.5 bg-emerald-200 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600" style="width: 85%"></div>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wider">Lost & Found</h3>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-center">
                    <i class="fa-solid fa-person-circle-question text-slate-300 text-3xl mb-2"></i>
                    <p class="text-xs text-slate-500">No new items reported this shift.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
