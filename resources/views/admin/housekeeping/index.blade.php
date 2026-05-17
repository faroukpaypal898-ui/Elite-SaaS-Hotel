@extends('layouts.admin')

@section('title', 'Housekeeping Dashboard')
@section('page_title', 'Housekeeping')

@section('content')
<div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div class="flex flex-wrap items-center gap-4">
        <a href="{{ route('admin.housekeeping.index', ['status' => 'all', 'branch_id' => request('branch_id')]) }}" class="px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request('status') === null || request('status') === 'all' ? 'bg-primary text-white shadow-lg shadow-primary/30' : 'bg-white dark:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-slate-700' }}">
            All Rooms
        </a>
        <a href="{{ route('admin.housekeeping.index', ['status' => 'dirty', 'branch_id' => request('branch_id')]) }}" class="px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request('status') === 'dirty' ? 'bg-rose-500 text-white shadow-lg shadow-rose-500/30' : 'bg-white dark:bg-slate-800 text-slate-500 hover:text-rose-500 border border-slate-200 dark:border-slate-700' }}">
            <i class="fa-solid fa-broom mr-1"></i> Dirty
        </a>
        <a href="{{ route('admin.housekeeping.index', ['status' => 'clean', 'branch_id' => request('branch_id')]) }}" class="px-6 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request('status') === 'clean' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/30' : 'bg-white dark:bg-slate-800 text-slate-500 hover:text-emerald-500 border border-slate-200 dark:border-slate-700' }}">
            <i class="fa-solid fa-sparkles mr-1"></i> Clean
        </a>
    </div>

    <div class="flex flex-wrap items-center gap-6">
        @if(isset($branches) && $branches->count() > 1)
        <div class="flex items-center gap-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Filter Branch:</label>
            <form action="{{ route('admin.housekeeping.index') }}" method="GET" class="flex items-center">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <select name="branch_id" onchange="this.form.submit()" class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2 text-xs font-bold outline-none focus:ring-2 focus:ring-primary transition-all dark:text-white">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        @endif

        <div class="flex items-center gap-2">
            <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-[10px] font-bold uppercase tracking-widest">{{ $cleaningTasks->count() }} Active Tasks</span>
        </div>
    </div>
</div>

<div class="flex flex-col xl:flex-row gap-8">
    <div class="flex-1">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($rooms as $room)
    <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 p-6 shadow-xl shadow-slate-200/40 dark:shadow-none transition-all hover:-translate-y-1">
        <div class="flex justify-between items-start mb-4">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl
                {{ $room->cleaning_status === 'clean' ? 'bg-emerald-50 text-emerald-500' : '' }}
                {{ $room->cleaning_status === 'dirty' ? 'bg-rose-50 text-rose-500' : '' }}
                {{ $room->cleaning_status === 'maintenance' ? 'bg-amber-50 text-amber-500' : '' }}
                {{ $room->cleaning_status === 'out_of_order' ? 'bg-slate-100 text-slate-700' : '' }}
            ">
                @if($room->cleaning_status === 'clean')
                    <i class="fa-solid fa-sparkles"></i>
                @elseif($room->cleaning_status === 'dirty')
                    <i class="fa-solid fa-broom"></i>
                @elseif($room->cleaning_status === 'out_of_order')
                    <i class="fa-solid fa-ban"></i>
                @else
                    <i class="fa-solid fa-wrench"></i>
                @endif
            </div>
            
            <form action="{{ route('admin.housekeeping.update', $room) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="cleaning_status" onchange="this.form.submit()" class="text-xs font-black uppercase tracking-widest rounded-xl border-none outline-none cursor-pointer py-2 pl-4 pr-8
                    {{ $room->cleaning_status === 'clean' ? 'bg-emerald-500 text-white' : '' }}
                    {{ $room->cleaning_status === 'dirty' ? 'bg-rose-500 text-white' : '' }}
                    {{ $room->cleaning_status === 'maintenance' ? 'bg-amber-500 text-white' : '' }}
                    {{ $room->cleaning_status === 'out_of_order' ? 'bg-slate-700 text-white' : '' }}
                ">
                    <option value="clean" {{ $room->cleaning_status === 'clean' ? 'selected' : '' }}>Clean</option>
                    <option value="dirty" {{ $room->cleaning_status === 'dirty' ? 'selected' : '' }}>Dirty</option>
                    <option value="maintenance" {{ $room->cleaning_status === 'maintenance' ? 'selected' : '' }}>Maint.</option>
                    <option value="out_of_order" {{ $room->cleaning_status === 'out_of_order' ? 'selected' : '' }}>Out of Order</option>
                </select>
            </form>
        </div>
        
        <div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white flex items-center gap-2">
                {{ $room->name }}
                @if($room->operational_status === 'maintenance' || $room->operational_status === 'out_of_order')
                    <span class="px-2 py-0.5 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 text-[9px] rounded-full uppercase tracking-widest">{{ str_replace('_', ' ', $room->operational_status) }}</span>
                @endif
            </h3>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1"><i class="fa-solid fa-building mr-1"></i> {{ $room->branch->name ?? 'Main Branch' }}</p>
        </div>

        <div class="mt-6 pt-6 border-t border-slate-50 dark:border-slate-700">
            @php
                $activeTask = $cleaningTasks->where('room_id', $room->id)->first();
            @endphp

            @if($activeTask)
                <div class="p-3 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800/30">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-[9px] font-black uppercase text-indigo-600 dark:text-indigo-400 tracking-widest">Assigned Task</span>
                        <span class="text-[8px] px-1.5 py-0.5 bg-indigo-600 text-white rounded font-bold uppercase">{{ $activeTask->status }}</span>
                    </div>
                    <p class="text-[11px] font-bold text-slate-700 dark:text-slate-300">{{ $activeTask->assignee->name ?? 'Staff' }}</p>
                </div>
            @else
                <form action="{{ route('admin.housekeeping.assign', $room) }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="assigned_to" class="w-full text-[10px] font-bold uppercase tracking-widest bg-slate-50 dark:bg-slate-900 border-none rounded-xl py-2 px-3 outline-none focus:ring-2 focus:ring-primary transition-all dark:text-white">
                        <option value="">Assign Staff...</option>
                        @foreach($housekeepers as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                    <div class="flex gap-2">
                        <select name="priority" class="flex-1 text-[10px] font-bold uppercase tracking-widest bg-slate-50 dark:bg-slate-900 border-none rounded-xl py-2 px-3 outline-none dark:text-white">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                        <button type="submit" class="px-3 py-2 bg-slate-800 dark:bg-slate-700 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-primary transition-all">Assign</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-16 text-center border border-slate-100 dark:border-slate-700">
            <div class="w-24 h-24 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 text-4xl mb-6">
                <i class="fa-solid fa-bed"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-2">No Rooms Found</h3>
            <p class="text-slate-500">There are no rooms matching the selected status.</p>
        </div>
    </div>
    @endforelse
        </div>
        <div class="mt-8">
            {{ $rooms->links() }}
        </div>
    </div>

    <!-- Sidebar: Active Tasks List -->
    <div class="w-full xl:w-96 space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/40 dark:shadow-none">
            <h3 class="text-xl font-black text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                <i class="fa-solid fa-list-check text-primary"></i> Active Tasks
            </h3>
            <div class="space-y-4">
                @forelse($cleaningTasks as $task)
                <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border border-slate-100 dark:border-slate-700/50">
                    <div class="flex justify-between items-start mb-2">
                        <div class="font-black text-slate-800 dark:text-white text-sm">Room {{ $task->room->name ?? 'N/A' }}</div>
                        <span class="px-2 py-0.5 bg-{{ $task->priorityBadgeColor() }}-100 text-{{ $task->priorityBadgeColor() }}-700 text-[8px] font-black uppercase rounded-full tracking-widest">{{ $task->priority }}</span>
                    </div>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-widest mb-3"><i class="fa-solid fa-user mr-1"></i> {{ $task->assignee->name ?? 'Unassigned' }}</p>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-[9px] font-black uppercase tracking-widest text-indigo-500">{{ $task->status }}</span>
                        <div class="flex gap-1">
                            <form action="{{ route('admin.maintenance.update-status', $task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="p-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-all text-[8px] font-black uppercase tracking-widest">Resolve</button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fa-solid fa-mug-hot text-slate-200 dark:text-slate-700 text-4xl mb-3"></i>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">No active cleaning tasks</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Room Statistics Mini-widget -->
        <div class="bg-primary rounded-[2.5rem] p-8 text-white shadow-xl shadow-primary/30">
            <h4 class="text-sm font-black uppercase tracking-widest mb-6 opacity-80">Shift Summary</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-bold uppercase tracking-widest">Dirty Rooms</span>
                    <span class="text-xl font-black">{{ $rooms->where('cleaning_status', 'dirty')->count() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs font-bold uppercase tracking-widest">Clean Rooms</span>
                    <span class="text-xl font-black">{{ $rooms->where('cleaning_status', 'clean')->count() }}</span>
                </div>
                <div class="w-full bg-white/20 h-1.5 rounded-full mt-4 overflow-hidden">
                    @php
                        $total = $rooms->count();
                        $clean = $rooms->where('cleaning_status', 'clean')->count();
                        $perc = $total > 0 ? ($clean / $total) * 100 : 0;
                    @endphp
                    <div class="bg-white h-full" style="width: {{ $perc }}%"></div>
                </div>
                <p class="text-[9px] font-bold uppercase tracking-widest opacity-70 text-center">{{ round($perc) }}% Cleaning Completed</p>
            </div>
        </div>
    </div>
</div>
@endsection
