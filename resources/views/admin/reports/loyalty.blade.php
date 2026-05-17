@extends('layouts.admin')

@section('title', 'Loyalty Program Report')
@section('page_title', 'Loyalty Report')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Total Points Earned</h3>
        <p class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($stats['total_earned']) }}</p>
    </div>
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Total Points Redeemed</h3>
        <p class="text-2xl font-black text-rose-600">{{ number_format($stats['total_redeemed']) }}</p>
    </div>
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Active Members</h3>
        <p class="text-2xl font-black text-slate-800 dark:text-white">{{ number_format($stats['active_members']) }}</p>
    </div>
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Redemption Rate</h3>
        <p class="text-2xl font-black text-indigo-600">{{ $stats['redemption_rate'] }}%</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
            <h3 class="font-bold text-slate-800 dark:text-white">Top Guests by Points</h3>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($topGuests as $guest)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $guest->name }}</p>
                    <p class="text-xs text-slate-500 capitalize">{{ $guest->loyalty_tier ?? 'Bronze' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-black text-indigo-600">{{ number_format($guest->loyalty_points_total_earned) }} pts</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
            <h3 class="font-bold text-slate-800 dark:text-white">Recent Transactions</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-700/50">
                        <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Date</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Guest</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Type</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500 text-right">Points</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($recentTransactions as $tx)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $tx->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-white">{{ $tx->user->name ?? 'Deleted Guest' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $tx->type === 'earn' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                {{ $tx->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-right {{ $tx->points > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $tx->points > 0 ? '+' : '' }}{{ number_format($tx->points) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
