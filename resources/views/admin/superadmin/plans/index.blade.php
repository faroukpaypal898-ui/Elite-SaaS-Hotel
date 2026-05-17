@extends('layouts.superadmin')

@section('title', 'Subscription Plans')
@section('page_title', 'Subscription Plans')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex flex-col md:flex-row md:items-center gap-4">
        <div>
            <h2 class="text-lg font-black text-slate-800 dark:text-white">Subscription Plans</h2>
            <p class="text-xs text-slate-400 mt-0.5">Manage what plans are available to hotel tenants on the platform.</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => 'Search plans...'])
    </div>
    
    <a href="{{ route('superadmin.plans.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl font-bold text-sm shadow transition">
        <i class="fa-solid fa-plus"></i> New Plan
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($plans as $plan)
    <div class="bg-white dark:bg-slate-800 rounded-2xl border {{ $plan->is_active ? 'border-slate-100 dark:border-slate-700' : 'border-rose-200 dark:border-rose-900/30' }} shadow-sm hover:shadow-md transition-shadow overflow-hidden">
        {{-- Top accent bar --}}
        <div class="h-1 w-full {{ $plan->is_active ? 'bg-gradient-to-r from-indigo-500 to-violet-500' : 'bg-slate-300 dark:bg-slate-600' }}"></div>
        
        <div class="p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-lg font-black text-slate-800 dark:text-white">{{ $plan->name }}</h3>
                    <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $plan->description ?? 'No description provided.' }}</p>
                </div>
                @if($plan->is_active)
                    <span class="px-2 py-0.5 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold rounded-full uppercase flex-shrink-0">Active</span>
                @else
                    <span class="px-2 py-0.5 bg-rose-50 dark:bg-rose-900/20 text-rose-500 text-[10px] font-bold rounded-full uppercase flex-shrink-0">Inactive</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-3 mb-5">
                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-3">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Monthly</p>
                    <p class="text-xl font-black text-slate-800 dark:text-white">${{ number_format($plan->price_monthly, 2) }}</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-3">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Yearly</p>
                    <p class="text-xl font-black text-slate-800 dark:text-white">${{ number_format($plan->price_yearly, 2) }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 text-sm text-slate-600 dark:text-slate-300 mb-5">
                <div class="flex items-center gap-1.5">
                    <i class="fa-solid fa-bed text-indigo-400 text-xs"></i>
                    <span class="font-semibold">{{ $plan->max_rooms }}</span>
                    <span class="text-slate-400 text-xs">rooms</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <i class="fa-solid fa-code-branch text-violet-400 text-xs"></i>
                    <span class="font-semibold">{{ $plan->max_branches }}</span>
                    <span class="text-slate-400 text-xs">branches</span>
                </div>
                <div class="flex items-center gap-1.5 ml-auto">
                    <i class="fa-solid fa-building text-slate-400 text-xs"></i>
                    <span class="font-semibold text-indigo-600">{{ $plan->hotels_count }}</span>
                    <span class="text-slate-400 text-xs">hotels</span>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('superadmin.plans.edit', $plan) }}" class="flex-1 text-center py-2 rounded-lg bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-bold transition">
                    <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                </a>
                <form action="{{ route('superadmin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Deactivate plan: {{ $plan->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-50 dark:bg-rose-900/20 hover:bg-rose-100 dark:hover:bg-rose-900/40 text-rose-500 text-sm font-bold transition">
                        <i class="fa-solid fa-ban"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 py-16 text-center text-slate-400">
        <i class="fa-solid fa-file-contract text-4xl mb-3 opacity-30"></i>
        <p class="font-semibold">No subscription plans yet.</p>
        <a href="{{ route('superadmin.plans.create') }}" class="text-indigo-500 hover:underline text-sm mt-1 inline-block">Create your first plan →</a>
    </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $plans->appends(request()->query())->links() }}
</div>
@endsection
