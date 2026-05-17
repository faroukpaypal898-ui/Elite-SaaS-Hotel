@extends('layouts.superadmin')

@section('title', 'Manage Hotels (Super Admin)')
@section('page_title', 'Hotels')

@section('content')
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
    <div class="flex items-center justify-between p-6 border-b border-slate-100 dark:border-slate-700">
        <div class="flex flex-col md:flex-row md:items-center gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-800 dark:text-white">All Hotels</h3>
                <p class="text-xs text-slate-400 mt-0.5">Manage your hotel portfolio across the network.</p>
            </div>
            
            {{-- Search Bar --}}
            @include('partials.search-bar', ['placeholder' => 'Search by name, email, or subdomain...'])
        </div>
        <a href="{{ route('superadmin.hotels.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold text-sm">
            <i class="fa-solid fa-plus mr-1"></i> Add Hotel
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b border-slate-50 dark:border-slate-700">
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">ID</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">Name</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">Subdomain</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">Subscription</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">Bookings</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400">Status</th>
                    <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                @forelse($hotels as $hotel)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                    <td class="px-6 py-4 text-xs font-mono font-bold text-indigo-600">#{{ $hotel->id }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $hotel->name }}</div>
                        <div class="text-xs text-slate-400">{{ $hotel->email ?? 'N/A' }} | {{ $hotel->phone ?? 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                            <a href="http://{{ $hotel->subdomain }}.{{ env('APP_DOMAIN', 'localhost') }}:8000" target="_blank" class="hover:text-indigo-600 transition">
                                {{ $hotel->subdomain }} <i class="fa-solid fa-external-link text-xs ml-1"></i>
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $hotel->subscriptionPlan->name ?? 'Free/Manual' }}</div>
                        <div class="text-xs font-semibold capitalize
                            @if($hotel->subscription_status == 'active') text-emerald-500
                            @elseif($hotel->subscription_status == 'trial') text-amber-500
                            @elseif($hotel->subscription_status == 'expired') text-rose-500
                            @else text-slate-400 @endif
                        ">{{ $hotel->subscription_status ?? 'Active' }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-800 dark:text-white">{{ $hotel->bookings_count }}</td>
                    <td class="px-6 py-4">
                        @if($hotel->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400">Active</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('superadmin.hotels.show', $hotel) }}" class="p-2 text-indigo-500 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition" title="View Centralized Report & Manage">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('superadmin.hotels.edit', $hotel) }}" class="p-2 text-slate-400 hover:text-indigo-600 bg-slate-50 hover:bg-slate-100 dark:bg-slate-700 dark:hover:bg-slate-600 rounded-lg transition">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('superadmin.hotels.destroy', $hotel) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this hotel? All associated data will be lost.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 dark:bg-slate-700 dark:hover:bg-rose-900/30 rounded-lg transition">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-10 text-center text-slate-400 text-sm">No hotels found. Start expanding your empire!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="p-6 border-t border-slate-100 dark:border-slate-700">
        {{ $hotels->appends(request()->query())->links() }}
    </div>
</div>
@endsection
