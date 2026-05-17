@extends('layouts.admin')

@section('title', 'Dynamic Pricing Rules')
@section('page_title', 'Pricing Engine')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Dynamic Pricing Rules</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Manage automated pricing adjustments for occupancy, weekends, and seasons.</p>
    </div>
    <div class="flex items-center gap-4">
        @include('partials.search-bar', ['placeholder' => 'Search rules...'])
        <a href="{{ route('admin.pricing-rules.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> New Rule
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-star"></i>
            </div>
            <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-1 rounded-full">Seasons</span>
        </div>
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Active Seasonal Rules</h3>
        <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $rules->where('type', 'season')->where('is_active', 1)->count() }}</p>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-1 rounded-full">Occupancy</span>
        </div>
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Occupancy Triggers</h3>
        <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $rules->where('type', 'occupancy')->where('is_active', 1)->count() }}</p>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <span class="text-xs font-bold text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 px-2.5 py-1 rounded-full">Weekend</span>
        </div>
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Weekend Adjustments</h3>
        <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $rules->where('type', 'weekend')->where('is_active', 1)->count() }}</p>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <span class="text-xs font-bold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-900/30 px-2.5 py-1 rounded-full">Manual</span>
        </div>
        <h3 class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">Manual Overrides</h3>
        <p class="text-2xl font-black text-slate-800 dark:text-white">{{ $rules->where('type', 'manual_override')->where('is_active', 1)->count() }}</p>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Priority</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Name</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Type</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Condition</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Adjustment</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($rules as $rule)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4">
                        <span class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300">
                            {{ $rule->priority }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $rule->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider 
                            @if($rule->type === 'season') bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20 dark:text-indigo-400
                            @elseif($rule->type === 'occupancy') bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400
                            @elseif($rule->type === 'weekend') bg-amber-50 text-amber-600 dark:bg-amber-900/20 dark:text-amber-400
                            @elseif($rule->type === 'manual_override') bg-rose-50 text-rose-600 dark:bg-rose-900/20 dark:text-rose-400
                            @else bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 @endif">
                            {{ str_replace('_', ' ', $rule->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                        @if($rule->type === 'occupancy')
                            {{ $rule->min_occupancy_percentage ?? 0 }}% - {{ $rule->max_occupancy_percentage ?? 100 }}%
                        @elseif($rule->start_date && $rule->end_date)
                            {{ \Carbon\Carbon::parse($rule->start_date)->format('M d') }} to {{ \Carbon\Carbon::parse($rule->end_date)->format('M d') }}
                        @else
                            Anytime
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold {{ $rule->adjustment_value > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                            {{ $rule->adjustment_value > 0 ? '+' : '' }}{{ $rule->adjustment_value }}{{ $rule->adjustment_type === 'percentage' ? '%' : ' ' . auth()->user()->hotel->currency }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($rule->is_active)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.pricing-rules.edit', $rule) }}" class="w-8 h-8 rounded-lg bg-slate-50 dark:bg-slate-700 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 flex items-center justify-center transition">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.pricing-rules.destroy', $rule) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this rule?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-slate-50 dark:bg-slate-700 text-slate-500 hover:text-rose-600 dark:hover:text-rose-400 flex items-center justify-center transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-700/50 text-slate-400 mb-4">
                            <i class="fa-solid fa-tags text-2xl"></i>
                        </div>
                        <h3 class="text-slate-800 dark:text-white font-bold mb-1">No Pricing Rules Found</h3>
                        <p class="text-slate-500 text-sm mb-4">You haven't set up any dynamic pricing rules yet.</p>
                        <a href="{{ route('admin.pricing-rules.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-indigo-700 transition">
                            <i class="fa-solid fa-plus"></i> Create Rule
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rules->hasPages())
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/50 border-t border-slate-100 dark:border-slate-700">
        {{ $rules->links() }}
    </div>
    @endif
</div>
@endsection
