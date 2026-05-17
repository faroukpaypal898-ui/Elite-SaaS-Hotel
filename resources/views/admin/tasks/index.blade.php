@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Operations & Task Management</p>
            <h1 class="text-2xl font-bold text-slate-800">Departmental Tasks</h1>
        </div>
        @php
            $jobTitle = DB::table('job_titles')->find(auth()->user()->job_title_id);
            $canAssign = $jobTitle && $jobTitle->level <= 4;
        @endphp
        
        @if($canAssign)
        <button onclick="document.getElementById('taskModal').classList.remove('hidden')" class="px-4 py-2 bg-primary text-white text-sm font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-105 transition active:scale-95 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            Assign New Task
        </button>
        @endif
    </div>

    <!-- Task Filter Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Pending</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $tasks->where('status', 'pending')->count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center text-amber-500">
                <i class="fa-solid fa-clock-rotate-left text-xl"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">In Progress</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $tasks->where('status', 'in_progress')->count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                <i class="fa-solid fa-spinner animate-spin-slow text-xl"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Completed Today</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $tasks->where('status', 'completed')->count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500">
                <i class="fa-solid fa-check-double text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Task List -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Task Details</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Priority</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Assigned To</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Due Date</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($tasks as $task)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800 text-sm">{{ $task->title }}</div>
                            <div class="text-[11px] text-slate-400 line-clamp-1">{{ $task->description }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $priorityColor = match($task->priority) {
                                    'emergency' => 'bg-rose-100 text-rose-700',
                                    'high' => 'bg-orange-100 text-orange-700',
                                    'medium' => 'bg-blue-100 text-blue-700',
                                    'low' => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="px-2 py-1 {{ $priorityColor }} text-[10px] font-bold rounded-lg uppercase tracking-wider">
                                {{ $task->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($task->assignee)
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center text-primary text-[10px] font-bold">
                                    {{ strtoupper(substr($task->assignee->name, 0, 2)) }}
                                </div>
                                <span class="text-sm text-slate-600">{{ $task->assignee->name }}</span>
                            </div>
                            @else
                            <span class="text-xs text-slate-400 italic">Unassigned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-600 font-medium">
                                {{ $task->due_at ? $task->due_at->format('M d, H:i') : 'No Deadline' }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = match($task->status) {
                                    'completed' => 'bg-emerald-100 text-emerald-700',
                                    'in_progress' => 'bg-indigo-100 text-indigo-700',
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'cancelled' => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="px-2 py-1 {{ $statusColor }} text-[10px] font-bold rounded-lg uppercase tracking-wider">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.tasks.update-status', $task->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <select onchange="this.form.submit()" name="status" class="text-[10px] font-bold bg-slate-50 border-slate-200 rounded-lg py-1 px-2 focus:ring-primary">
                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $task->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <i class="fa-solid fa-clipboard-list text-5xl mb-4"></i>
                                <p class="text-sm font-bold uppercase tracking-widest">No tasks found in your department</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 bg-slate-50 border-t border-slate-100">
            {{ $tasks->links() }}
        </div>
    </div>
</div>

<!-- Task Creation Modal -->
<div id="taskModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden px-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all scale-100">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-800">Assign New Departmental Task</h3>
            <button onclick="document.getElementById('taskModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form action="{{ route('admin.tasks.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 block">Task Title</label>
                <input type="text" name="title" required class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-primary focus:border-primary" placeholder="e.g. Inspect AC in Suite 502">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 block">Description</label>
                <textarea name="description" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-primary focus:border-primary" rows="3" placeholder="Additional details..."></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 block">Priority</label>
                    <select name="priority" required class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-primary">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="emergency">Emergency</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 block">Due Date</label>
                    <input type="datetime-local" name="due_at" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-primary">
                </div>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 block">Assign To</label>
                <select name="assigned_to" class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-primary">
                    <option value="">Unassigned (Open for all)</option>
                    @foreach(App\Models\User::where('hotel_id', auth()->user()->hotel_id)->where('department_id', auth()->user()->department_id)->get() as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/30 hover:bg-primary-dark transition active:scale-[0.98]">
                    Create & Assign Task
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .animate-spin-slow {
        animation: spin 3s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endsection
