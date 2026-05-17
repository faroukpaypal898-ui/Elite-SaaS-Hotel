@extends('layouts.admin')

@section('title', __('branches.manage_branches'))
@section('page_title', __('branches.hotel_branches'))

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white uppercase tracking-wider">{{ __('branches.hotel_branches') }}</h2>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ $branches->total() }} {{ __('branches.branches_managed_desc') }}</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => __('branches.search_placeholder')])
    </div>
    
    <div class="flex items-center space-x-4">
        @php
            $hotel = $current_hotel ?? auth()->user()->hotel;
            $used = $branches->count();
            $max = $hotel ? $hotel->maxBranches() : 0;
            $percent = $max > 0 ? min(100, ($used / $max) * 100) : 0;
        @endphp
        
        @if($hotel && $hotel->subscriptionPlan)
        <div class="hidden md:flex flex-col items-end mr-4">
            <span class="text-xs text-slate-500 dark:text-slate-400 mb-1">{{ __('branches.plan_usage') }}: {{ $used }} / {{ $max }} {{ __('branches.branches') }}</span>
            <div class="w-32 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full {{ $percent > 90 ? 'bg-rose-500' : ($percent > 70 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $percent }}%"></div>
            </div>
        </div>
        @endif

        <a href="{{ route('admin.branches.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md transition flex items-center space-x-2 {{ ($hotel && !$hotel->canAddBranch()) ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
            <i class="fa-solid {{ ($hotel && !$hotel->canAddBranch()) ? 'fa-lock' : 'fa-plus' }}"></i>
            <span>{{ __('branches.add_new_branch') }}</span>
        </a>
    </div>
</div>

@if($hotel && !$hotel->canAddBranch())
<div class="mb-6 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl flex items-center justify-between">
    <div class="flex items-center space-x-3 text-amber-800 dark:text-amber-300">
        <i class="fa-solid fa-circle-info text-xl"></i>
        <span>
            <strong>{{ __('branches.limit_reached') }}</strong> {{ __('branches.limit_desc', ['max' => $max]) }}
        </span>
    </div>
    <a href="{{ route('admin.subscription.index') }}" class="text-sm font-bold text-amber-900 dark:text-amber-200 underline hover:no-underline">
        {{ __('branches.upgrade_now') }} →
    </a>
</div>
@endif

<div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm overflow-hidden border dark:border-slate-700 transition-colors">
    <table class="w-full text-left">
        <thead class="bg-slate-50 dark:bg-slate-900/50 border-b dark:border-slate-700">
            <tr>
                <th class="p-4 font-semibold text-slate-600 dark:text-slate-400">{{ __('common.name') }}</th>
                <th class="p-4 font-semibold text-slate-600 dark:text-slate-400">{{ __('branches.location') }}</th>
                <th class="p-4 font-semibold text-slate-600 dark:text-slate-400">{{ __('branches.contact') }}</th>
                <th class="p-4 font-semibold text-slate-600 dark:text-slate-400">{{ __('common.status') }}</th>
                <th class="p-4 font-semibold text-slate-600 dark:text-slate-400 text-right">{{ __('common.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y dark:divide-slate-700">
            @forelse($branches as $branch)
            <tr class="border-b dark:border-slate-700 transition hover:bg-slate-50 dark:hover:bg-slate-700/50">
                <td class="p-4">
                    <div class="font-medium text-slate-800 dark:text-white">{{ $branch->name }}</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">#{{ $branch->id }}</div>
                </td>
                <td class="p-4">
                    <div class="text-sm text-slate-600 dark:text-slate-300">{{ $branch->city }}</div>
                    <div class="text-xs text-slate-500">{{ $branch->address }}</div>
                </td>
                <td class="p-4">
                    <div class="text-sm text-slate-600 dark:text-slate-300">{{ $branch->phone }}</div>
                    <div class="text-xs text-slate-500">{{ $branch->email }}</div>
                </td>
                <td class="p-4">
                    @if($branch->is_active)
                        <span class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ __('branches.active') }}</span>
                    @else
                        <span class="bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ __('branches.inactive') }}</span>
                    @endif
                </td>
                <td class="p-4 text-right">
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.branches.edit', $branch) }}" class="p-2 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/50 rounded-lg transition">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" onsubmit="return confirm('{{ __('branches.delete_confirm') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/50 rounded-lg transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-12 text-center text-slate-400 dark:text-slate-500 italic">{{ __('branches.no_branches') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t dark:border-slate-700">
        {{ $branches->appends(request()->query())->links() }}
    </div>
</div>
@endsection
