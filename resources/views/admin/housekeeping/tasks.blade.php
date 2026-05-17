@extends('layouts.admin')

@section('title', __('housekeeping.tasks_center'))
@section('page_title', __('housekeeping.tasks_center'))

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <h2 class="text-3xl font-black text-slate-800 dark:text-white flex items-center gap-3">
        <i class="fa-solid fa-list-check text-primary"></i> {{ __('housekeeping.tasks_center') }}
    </h2>
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.housekeeping.index') }}" class="px-6 py-3 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-2xl hover:bg-slate-200 transition font-black uppercase tracking-widest text-xs flex items-center gap-2">
            <i class="fa-solid fa-bed"></i> {{ __('housekeeping.room_inventory') }}
        </a>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/40 dark:shadow-none overflow-hidden">
    <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex gap-4">
            <a href="{{ route('admin.housekeeping.tasks', ['status' => 'all']) }}" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition {{ !request('status') || request('status') === 'all' ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-900 text-slate-500' }}">{{ __('housekeeping.all') }}</a>
            <a href="{{ route('admin.housekeeping.tasks', ['status' => 'open']) }}" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition {{ request('status') === 'open' ? 'bg-amber-500 text-white' : 'bg-slate-100 dark:bg-slate-900 text-slate-500' }}">{{ __('housekeeping.pending') }}</a>
            <a href="{{ route('admin.housekeeping.tasks', ['status' => 'in_progress']) }}" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition {{ request('status') === 'in_progress' ? 'bg-blue-500 text-white' : 'bg-slate-100 dark:bg-slate-900 text-slate-500' }}">{{ __('housekeeping.in_progress') }}</a>
            <a href="{{ route('admin.housekeeping.tasks', ['status' => 'resolved']) }}" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition {{ request('status') === 'resolved' ? 'bg-emerald-500 text-white' : 'bg-slate-100 dark:bg-slate-900 text-slate-500' }}">{{ __('housekeeping.resolved') }}</a>
        </div>
        <div class="flex-1 max-w-md w-full">
            <form action="{{ route('admin.housekeeping.tasks') }}" method="GET" class="relative" id="searchForm">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status">
                @endif') }}
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" id="searchInput" oninput="autoSubmit(this)" value="{{ request('search') }}" placeholder="{{ __('Search tasks by room or staff...') }}" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl pl-12 pr-6 py-2.5 text-xs font-bold focus:ring-2 ring-primary transition">
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black uppercase tracking-widest text-slate-400">
                <tr>
                    <th class="px-8 py-5">{{ __('housekeeping.task_room') }}</th>
                    <th class="px-8 py-5 text-center">{{ __('housekeeping.staff_assigned') }}</th>
                    <th class="px-8 py-5 text-center">{{ __('housekeeping.priority') }}</th>
                    <th class="px-8 py-5 text-center">{{ __('housekeeping.status') }}</th>
                    <th class="px-8 py-5 text-right">{{ __('housekeeping.action') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                @forelse($tasks as $task)
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-900/30 transition-all">
                    <td class="px-8 py-6">
                        <div class="font-black text-slate-800 dark:text-white mb-1">{{ $task->title }}</div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold text-primary uppercase">{{ __('housekeeping.room {{ $task->room->name ?? 'N/A' }}</span>
                            <span class="text-slate-300 dark:text-slate-600">|</span>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $task->created_at->diffForHumans() }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6 text-center">
                        @if($task->assignee)
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-[10px] font-black mb-1">
                                {{ strtoupper(substr($task->assignee->name, 0, 2)) }}
                            </div>
                            <span class="text-[11px] font-bold text-slate-600 dark:text-slate-400">{{ $task->assignee->name }}</span>
                        </div>
                        @else
                        <span class="text-[10px] font-bold text-slate-400 uppercase italic">{{ __('housekeeping.pending') }}</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-center">
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-{{ $task->priorityBadgeColor() }}-100 text-{{ $task->priorityBadgeColor() }}-700 dark:bg-{{ $task->priorityBadgeColor() }}-900/30 dark:text-{{ $task->priorityBadgeColor() }}-400">
                            {{ $task->priority }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-center">
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-{{ $task->statusBadgeColor() }}-100 text-{{ $task->statusBadgeColor() }}-700 dark:bg-{{ $task->statusBadgeColor() }}-900/30 dark:text-{{ $task->statusBadgeColor() }}-400 border border-{{ $task->statusBadgeColor() }}-200 dark:border-none">
                            {{ str_replace('_', ' ', $task->status) }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-right">
                        @if($task->status !== 'resolved')
                        <form action="{{ route('admin.maintenance.update-status', $task->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="px-4 py-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition shadow-lg shadow-emerald-500/20 text-[10px] font-black uppercase tracking-widest">
                                {{ __('housekeeping.complete') }}
                            </button>
                        </form>
                        @else
                        <span class="text-[10px] font-black text-emerald-500 uppercase"><i class="fa-solid fa-circle-check"></i> {{ __('housekeeping.resolved') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto text-slate-200 dark:text-slate-700 text-3xl mb-4">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>
                            <h4 class="text-lg font-black text-slate-900 dark:text-white mb-1">{{ __('housekeeping.no_tasks_found') }}</h4>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">{{ __('housekeeping.everything_up_to_date') }}</p>
                        </div>
                    </td>
                </tr>
                @endforelse') }}
            </tbody>
        </table>
    </div>

    @if($tasks->hasPages())
    <div class="p-8 bg-slate-50 dark:bg-slate-900/50">
        {{ $tasks->links() }}
    </div>
    @endif
</div>
@endsection
