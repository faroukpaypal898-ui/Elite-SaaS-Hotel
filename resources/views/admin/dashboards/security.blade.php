@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium">Safety & Loss Prevention Division</p>
            <h1 class="text-2xl font-bold text-slate-800">Security Operations Center</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold border border-red-200">High Alert</span>
            <span class="text-slate-400 text-sm italic">{{ now()->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Security Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-50 rounded-xl">
                    <i class="fa-solid fa-triangle-exclamation text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Active Incidents</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $activeIncidents }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 rounded-xl">
                    <i class="fa-solid fa-users-viewfinder text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Patrols Today</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $patrolsCompleted }}/{{ $patrolsTotal ?: 1 }}</h3>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-slate-50 rounded-xl">
                    <i class="fa-solid fa-id-card text-slate-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Active Visitors</p>
                    <h3 class="text-2xl font-bold text-slate-800">0</h3> <!-- No visitor system yet -->
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-emerald-50 rounded-xl">
                    <i class="fa-solid fa-video text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">CCTV Uptime</p>
                    <h3 class="text-2xl font-bold text-slate-800">99.8%</h3> <!-- Hardware integration mocked -->
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Incident Log -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Shift Incident Log</h3>
                <button class="text-red-600 text-sm font-bold hover:underline">Log Incident</button>
            </div>
            <div class="p-6 space-y-4">
                @forelse($incidentLogs as $log)
                <div class="flex gap-4 p-4 {{ $log->status == 'completed' ? 'bg-slate-50 border-slate-100' : 'bg-red-50 border-red-100' }} rounded-xl border">
                    <div class="w-2 h-2 rounded-full {{ $log->status == 'completed' ? 'bg-slate-400' : 'bg-red-600 animate-pulse' }} mt-1.5"></div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-bold {{ $log->status == 'completed' ? 'text-slate-800' : 'text-red-800' }} uppercase tracking-wider">{{ $log->title }}</span>
                            <span class="text-[10px] {{ $log->status == 'completed' ? 'text-slate-500' : 'text-red-600' }} font-bold">
                                {{ \Carbon\Carbon::parse($log->created_at)->format('H:i A') }}
                            </span>
                        </div>
                        <p class="text-xs {{ $log->status == 'completed' ? 'text-slate-600' : 'text-red-700' }} leading-relaxed">{{ $log->description }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center text-slate-400 py-4">No critical incidents logged today.</div>
                @endforelse
            </div>
        </div>

        <!-- Patrol & Handover -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-clipboard-check text-blue-500"></i>
                Shift Handover
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <p class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Current Shift Leader</p>
                    <p class="text-sm text-slate-600">{{ auth()->user()->name }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <p class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Key Management</p>
                    <div class="flex justify-between text-[10px] font-bold text-slate-500">
                        <span>Master Key: IN SAFE</span>
                        <span>Emergency Kit: SEALED</span>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wider">Scheduled Patrols</h3>
                <div class="space-y-3">
                    @forelse($scheduledPatrols as $patrol)
                    <div class="flex items-center justify-between p-3 {{ $patrol->status == 'completed' ? 'bg-slate-50' : 'bg-blue-50' }} rounded-lg">
                        <span class="text-xs {{ $patrol->status == 'completed' ? 'text-slate-400' : 'text-blue-800' }} font-bold">
                            {{ \Carbon\Carbon::parse($patrol->due_at)->format('H:i') }} - {{ $patrol->title }}
                        </span>
                        @if($patrol->status == 'completed')
                        <i class="fa-solid fa-circle-check text-slate-200"></i>
                        @else
                        <i class="fa-solid fa-clock text-blue-400"></i>
                        @endif
                    </div>
                    @empty
                    <div class="text-center text-slate-400 text-xs py-2">No patrols scheduled.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
