@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">{{ __('integrations.control_center') }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('integrations.control_center_desc') }}</p>
        </div>
        <button onclick="location.reload()" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest text-slate-700 dark:text-slate-300 transition flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-rotate"></i>
            {{ __('integrations.refresh') }}
        </button>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Streams -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-network-wired"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('integrations.total_streams') }}</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($metrics['total']) }}</h3>
            </div>
        </div>

        <!-- Success Rate -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('integrations.success_rate') }}</p>
                <h3 class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ $metrics['success_rate'] }}%</h3>
            </div>
        </div>

        <!-- Avg Latency -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('integrations.avg_latency') }}</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $metrics['avg_latency'] }}<span class="text-xs ml-1 opacity-50">ms</span></h3>
            </div>
        </div>

        <!-- Critical Failures -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('integrations.critical_failures') }}</p>
                <h3 class="text-2xl font-black text-rose-600 dark:text-rose-400">{{ $metrics['failed_count'] }}</h3>
            </div>
        </div>
    </div>

    <!-- Webhooks Log Table -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 flex justify-between items-center">
            <h6 class="text-sm font-black uppercase tracking-widest text-slate-800 dark:text-white">{{ __('integrations.live_logs') }}</h6>
            <form action="{{ route('admin.integrations.webhooks.index') }}" method="GET">
                <select name="status" class="bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold px-3 py-1.5 focus:ring-primary transition" onchange="this.form.submit()">
                    <option value="">{{ __('integrations.all_statuses') }}</option>
                    <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>{{ __('common.processed') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('common.pending') }}</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>{{ __('common.failed') }}</option>
                </select>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/30">
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('integrations.source_event') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('integrations.reference_id') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('common.status') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('integrations.latency') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('common.retries') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('integrations.timestamp') }}</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @forelse($webhooks as $webhook)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/20 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 flex items-center justify-center">
                                    @if($webhook->source === 'booking.com')
                                        <i class="fa-solid fa-hotel text-xs text-blue-500"></i>
                                    @else
                                        <i class="fa-solid fa-globe text-xs text-emerald-500"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs font-black text-slate-800 dark:text-white capitalize">{{ $webhook->source }}</p>
                                    <p class="text-[10px] text-slate-400 font-medium">{{ $webhook->event_type }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <code class="text-[11px] font-mono bg-slate-100 dark:bg-slate-900 px-1.5 py-0.5 rounded text-indigo-600 dark:text-indigo-400 font-bold">
                                {{ $webhook->reference_id }}
                            </code>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = [
                                    'processed' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                    'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    'failed' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400'
                                ][$webhook->status] ?? 'bg-slate-100 text-slate-600';
                            @endphp
                            <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $statusClasses }}">
                                {{ __('common.' . $webhook->status) ?? $webhook->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($webhook->processing_time_ms)
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $webhook->processing_time_ms }}ms</span>
                            @else
                                <span class="text-slate-300">--</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $webhook->retries }}</span>
                                <span class="text-[10px] text-slate-400">/ 3</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $webhook->created_at->format('M d, H:i') }}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $webhook->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.integrations.webhooks.show', $webhook) }}" class="p-2 bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-primary transition rounded-lg border border-slate-100 dark:border-slate-700" title="{{ __('integrations.view_details') }}">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                @if($webhook->status === 'failed')
                                    <form action="{{ route('admin.integrations.webhooks.retry', $webhook) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-2 bg-slate-50 dark:bg-slate-900 text-slate-400 hover:text-amber-500 transition rounded-lg border border-slate-100 dark:border-slate-700" title="{{ __('integrations.retry_manually') }}">
                                            <i class="fa-solid fa-rotate text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-20 text-center">
                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 dark:border-slate-700 text-slate-300 text-2xl">
                                <i class="fa-solid fa-inbox"></i>
                            </div>
                            <p class="text-slate-400 text-sm font-medium">{{ __('integrations.no_logs') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-slate-50 dark:border-slate-700">
            {{ $webhooks->links() }}
        </div>
    </div>
</div>
@endsection
