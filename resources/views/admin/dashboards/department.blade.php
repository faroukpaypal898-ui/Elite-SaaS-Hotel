@extends('layouts.admin')

@section('title', 'Department Dashboard - ' . ($current_hotel->name ?? 'Hotel'))
@section('page_title', $department->name . ' Department')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-primary to-indigo-600 rounded-2xl p-8 text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-3xl font-black mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-indigo-100 text-lg opacity-90">Here's what's happening in the {{ $department->name }} department today.</p>
        </div>
        <div class="absolute right-0 top-0 w-64 h-full opacity-10 pointer-events-none">
            <i class="fa-solid fa-building text-9xl transform translate-x-8 -translate-y-8"></i>
        </div>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider mb-1">Team Members</p>
                <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ $teamCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-lg flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider mb-1">Active Tasks</p>
                <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ $tasksCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400 rounded-lg flex items-center justify-center text-xl">
                <i class="fa-solid fa-list-check"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider mb-1">Pending Leaves</p>
                <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ $pendingLeaves }}</h3>
            </div>
            <div class="w-12 h-12 bg-rose-100 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400 rounded-lg flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Team Overview -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">
                <i class="fa-solid fa-people-group mr-2 text-indigo-500"></i> Team Overview
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Manage your team's shifts, attendance, and leave requests.</p>
            <div class="space-y-2">
                <a href="{{ route('admin.hr.employees.index', ['department_id' => $department->id]) }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-user-tie w-5 text-center mr-2"></i> View Employee Directory
                </a>
                <a href="{{ route('admin.hr.shifts.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-clock w-5 text-center mr-2"></i> Shift Roster
                </a>
                <a href="{{ route('admin.hr.leaves.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-plane-departure w-5 text-center mr-2"></i> Leave Approvals
                    @if($pendingLeaves > 0)
                        <span class="float-right bg-rose-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $pendingLeaves }} Pending</span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Department Operations -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">
                <i class="fa-solid fa-clipboard-check mr-2 text-emerald-500"></i> Operations
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Track departmental tasks and service requests.</p>
            <div class="space-y-2">
                <a href="{{ route('admin.tasks.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-list-ul w-5 text-center mr-2"></i> Task Board
                </a>
                
                @if($department->slug === 'maintenance' || auth()->user()->can('manage maintenance'))
                <a href="{{ route('admin.maintenance.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-wrench w-5 text-center mr-2 text-zinc-500"></i> Maintenance Requests
                </a>
                @endif

                @if($department->slug === 'spa' || auth()->user()->can('manage spa'))
                <a href="{{ route('admin.spa.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-spa w-5 text-center mr-2 text-pink-500"></i> Spa Bookings
                </a>
                @endif
                
                @if($department->slug === 'events' || auth()->user()->can('manage events'))
                <a href="{{ route('admin.events.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-calendar-star w-5 text-center mr-2 text-violet-500"></i> Events Management
                </a>
                @endif

                @if($department->slug === 'laundry' || auth()->user()->can('manage laundry'))
                <a href="{{ route('admin.laundry.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-shirt w-5 text-center mr-2 text-cyan-500"></i> Laundry Services
                </a>
                @endif
                
                @if($department->slug === 'security' || auth()->user()->can('manage security'))
                <a href="{{ route('admin.security.index') }}" class="block px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium text-sm text-slate-700 dark:text-slate-300">
                    <i class="fa-solid fa-shield-halved w-5 text-center mr-2 text-slate-500"></i> Security Logs
                </a>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
