@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    {{-- Breadcrumbs & Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
                <a href="{{ route('admin.integrations.webhooks.index') }}" class="hover:text-primary transition">Integrations</a>
                <i class="fa-solid fa-chevron-right text-[8px]"></i>
                <span class="text-slate-600 dark:text-slate-300">Event #{{ $webhook->reference_id }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">Webhook Investigation</h1>
        </div>
        <div class="flex items-center gap-3">
            @if($webhook->status === 'failed')
                <form action="{{ route('admin.integrations.webhooks.retry', $webhook) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition shadow-lg shadow-amber-500/20 flex items-center gap-2">
                        <i class="fa-solid fa-rotate"></i>
                        Manual Retry
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.integrations.webhooks.index') }}" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-400 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar: Metadata -->
        <div class="space-y-6">
            <!-- Event Summary Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-6 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <h6 class="text-sm font-black uppercase tracking-widest text-slate-800 dark:text-white">Event Summary</h6>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Source</span>
                            <span class="text-xs font-black text-slate-800 dark:text-white uppercase">{{ $webhook->source }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Event Type</span>
                            <span class="text-xs font-black text-primary">{{ $webhook->event_type }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Status</span>
                            @php
                                $statusClasses = [
                                    'processed' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                    'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    'failed' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400'
                                ][$webhook->status] ?? 'bg-slate-100 text-slate-600';
                            @endphp
                            <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $statusClasses }}">
                                {{ $webhook->status }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Latency</span>
                            <span class="text-xs font-black text-slate-800 dark:text-white">{{ $webhook->processing_time_ms ?? '-' }}ms</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-slate-50 dark:border-slate-700">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Received At</span>
                            <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400">{{ $webhook->created_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Audit Trail Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-6 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 flex items-center justify-center">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <h6 class="text-sm font-black uppercase tracking-widest text-slate-800 dark:text-white">Audit Trail</h6>
                </div>
                <div class="p-6 space-y-6">
                    @forelse($audits as $audit)
                    <div class="flex gap-4 relative">
                        @if(!$loop->last)
                            <div class="absolute left-4 top-8 bottom-[-24px] w-0.5 bg-slate-100 dark:bg-slate-700"></div>
                        @endif
                        <div class="w-8 h-8 rounded-full bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 flex items-center justify-center flex-shrink-0 z-10">
                            <i class="fa-solid {{ $audit->action === 'manual_retry' ? 'fa-rotate text-amber-500' : 'fa-check text-emerald-500' }} text-[10px]"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ str_replace('_', ' ', $audit->action) }}</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $audit->user->name ?? 'System' }} • {{ $audit->created_at->diffForHumans() }}</p>
                            <p class="text-[11px] text-primary font-bold mt-1 leading-relaxed">{{ $audit->result }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-[11px] text-slate-400 italic">No audit events recorded.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Main Content: Payload -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Error Alert -->
            @if($webhook->error_message)
            <div class="bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800/50 rounded-2xl p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-rose-500 text-white flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-circle-exclamation text-xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-rose-800 dark:text-rose-300 mb-1">Processing Failure</h3>
                    <p class="text-xs font-bold text-rose-900 dark:text-rose-200 leading-relaxed">{{ $webhook->error_message }}</p>
                </div>
            </div>
            @endif

            <!-- JSON Payload Viewer -->
            <div class="bg-slate-900 rounded-2xl shadow-xl overflow-hidden border border-slate-800">
                <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <div class="flex gap-1.5 mr-2">
                            <div class="w-3 h-3 rounded-full bg-rose-500/50"></div>
                            <div class="w-3 h-3 rounded-full bg-amber-500/50"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-500/50"></div>
                        </div>
                        <h6 class="text-[11px] font-black uppercase tracking-widest text-slate-400">Raw Webhook Payload</h6>
                    </div>
                    <button onclick="copyPayload()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition flex items-center gap-2">
                        <i class="fa-solid fa-copy"></i>
                        Copy JSON
                    </button>
                </div>
                <div class="p-0">
                    <pre id="payloadContent" class="p-6 text-[12px] font-mono text-indigo-300 overflow-auto max-h-[600px] custom-scrollbar selection:bg-indigo-500/30">{{ json_encode($webhook->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyPayload() {
        const text = document.getElementById('payloadContent').innerText;
        navigator.clipboard.writeText(text).then(() => {
            toastr.success('Payload copied to clipboard');
        });
    }
</script>

<style>
    #payloadContent::-webkit-scrollbar { width: 8px; }
    #payloadContent::-webkit-scrollbar-track { background: #0f172a; }
    #payloadContent::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
    #payloadContent::-webkit-scrollbar-thumb:hover { background: #334155; }
</style>
@endsection
