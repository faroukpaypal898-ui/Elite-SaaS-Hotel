@extends('layouts.admin')

@section('title', 'Night Audit')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <p class="text-sm text-slate-500 font-medium uppercase tracking-wider">{{ __('Finance & Operations') }}</p>
            <h1 class="text-2xl font-bold text-slate-800">{{ __('Night Audit Procedures') }}</h1>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold border border-indigo-200">{{ __('System Live') }}</span>
            <span class="text-slate-400 text-sm italic">{{ \Carbon\Carbon::parse($today)->format('l, d M Y') }}</span>
        </div>
    </div>

    <!-- Audit Status Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h3 class="font-bold text-slate-800 text-lg">{{ __('End of Day Processing') }}</h3>
            <p class="text-sm text-slate-500 mt-1">{{ __('The Night Audit must be run daily to post room charges, reconcile accounts, and roll over the business date.') }}</p>
        </div>
        
        <div class="p-6 bg-slate-50">
            @if($todayAudit)
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-check text-2xl text-emerald-600"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-emerald-700">Audit Completed for Today</h4>
                        <p class="text-sm text-slate-600 mt-1">The business day for {{ \Carbon\Carbon::parse($today)->format('M d, Y has been successfully closed by {{ $todayAudit->runBy->name ?? 'System' }}.</p>
                        
                        <div class="mt-4 flex gap-4 text-sm font-medium text-slate-700">
                            <span class="bg-white px-3 py-1 rounded-lg border border-slate-200 shadow-sm"><i class="fa-solid fa-bed text-blue-500 mr-2"></i> Occupancy: {{ number_format($todayAudit->summary_json['occupancy_rate'] ?? 0, 1) }}%</span>
                            <span class="bg-white px-3 py-1 rounded-lg border border-slate-200 shadow-sm"><i class="fa-solid fa-money-bill-trend-up text-emerald-500 mr-2"></i> ADR: ${{ number_format($todayAudit->summary_json['adr'] ?? 0, 2) }}</span>
                            <span class="bg-white px-3 py-1 rounded-lg border border-slate-200 shadow-sm"><i class="fa-solid fa-file-invoice-dollar text-indigo-500 mr-2"></i> Rev. Posted: ${{ number_format($todayAudit->summary_json['revenue_posted'] ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-moon text-2xl text-amber-600"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-amber-700">Audit Pending for Today</h4>
                            <p class="text-sm text-slate-600 mt-1">The business day for {{ \Carbon\Carbon::parse($today)->format('M d, Y') }} has not been closed yet. Running the audit will post charges to all currently checked-in guests.</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.finance.night-audit.run') }}" method="POST" onsubmit="return confirm('Are you sure you want to run the Night Audit? This will post all nightly room charges to guest folios.');">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center gap-2">
                            <i class="fa-solid fa-play"></i> Run Night Audit
                        </button>
                    </form>
                </div>
            @endif') }}
        </div>
    </div>

    <!-- Audit History Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center">
            <h3 class="font-bold text-slate-800">{{ __('Historical Audit Logs') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">{{ __('Audit Date') }}</th>
                        <th class="px-6 py-4">{{ __('Status') }}</th>
                        <th class="px-6 py-4">{{ __('Executed By') }}</th>
                        <th class="px-6 py-4">{{ __('Execution Time') }}</th>
                        <th class="px-6 py-4">{{ __('Rev. Posted') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-bold text-slate-800">
                            {{ $log->audit_date->format('M d, Y
                        </td>
                        <td class="px-6 py-4">
                            @if($log->status === 'completed')
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded text-[10px] font-bold uppercase tracking-widest">Completed</span>
                            @elseif($log->status === 'running')
                                <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-[10px] font-bold uppercase tracking-widest">Running</span>
                            @else
                                <span class="px-2 py-1 bg-rose-100 text-rose-700 rounded text-[10px] font-bold uppercase tracking-widest">Failed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $log->runBy->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $log->completed_at ? $log->completed_at->format('H:i:s') : 'N/A' }}
                            @if($log->started_at && $log->completed_at)
                                <span class="text-[10px] text-slate-400 block">({{ $log->started_at->diffInSeconds($log->completed_at) }}s elapsed)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-700">
                            ${{ number_format($log->summary_json['revenue_posted'] ?? 0, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <i class="fa-solid fa-moon text-3xl mb-3 opacity-50 block"></i>
                            <p>No night audit logs found.</p>
                        </td>
                    </tr>
                    @endforelse') }}
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="p-4 border-t border-slate-50">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
