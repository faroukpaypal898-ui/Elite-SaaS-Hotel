@extends('layouts.superadmin')

@section('title', 'Platform Billing Log')
@section('page_title', 'Financial Oversight')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white">Platform Billing History</h1>
            <p class="text-sm text-slate-400 mt-0.5">Global transaction log of all hotel subscriptions and upgrades.</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => 'Search invoices...'])
    </div>
    <div class="bg-white dark:bg-slate-800 px-6 py-4 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm flex items-center gap-6">
        <div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">MRR (Last 30 Days)</p>
            <p class="text-2xl font-black text-emerald-600">${{ number_format($mrr, 0) }}</p>
        </div>
        <div class="w-10 h-10 rounded-full bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-500">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Invoice #</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Hotel / Tenant</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Plan Upgrade</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Gateway</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Amount</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Date</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($invoices as $invoice)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <span class="text-xs font-mono font-bold text-indigo-600 uppercase">{{ $invoice->invoice_number }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $invoice->hotel->name }}</div>
                        <div class="text-[10px] text-slate-400 font-semibold uppercase">{{ $invoice->hotel->subdomain }}.localhost</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-lg text-[10px] font-black uppercase tracking-widest">
                            {{ $invoice->subscriptionPlan->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-blue-600 uppercase">
                            <i class="fa-solid fa-credit-card text-[8px]"></i>
                            {{ $invoice->payment_method ?? 'Stripe' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-black text-slate-800 dark:text-white">${{ number_format($invoice->amount / 100, 2) }}</div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $invoice->currency }}</p>
                    </td>
                    <td class="px-6 py-4 text-xs font-semibold text-slate-500">
                        {{ $invoice->invoice_date->format('M d, Y @ H:i') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-1.5 text-[10px] font-black text-emerald-600 uppercase">
                            <i class="fa-solid fa-circle text-[6px]"></i>
                            {{ $invoice->status }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('superadmin.billing.download', $invoice) }}" class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 dark:bg-slate-700 hover:bg-indigo-600 hover:text-white text-slate-600 dark:text-slate-300 rounded-lg text-[10px] font-black uppercase tracking-widest transition shadow-sm">
                            <i class="fa-solid fa-download"></i>
                            Download
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-20 text-center text-slate-400 italic">No transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700">
        {{ $invoices->links() }}
    </div>
    @endif
</div>
@endsection
