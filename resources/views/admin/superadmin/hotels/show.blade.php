@extends('layouts.superadmin')

@section('title', 'Hotel Details - ' . $hotel->name)
@section('page_title', 'Hotel Overview')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('superadmin.hotels.index') }}" class="text-slate-500 hover:text-indigo-600 transition flex items-center gap-2">
        <i class="fa-solid fa-arrow-left"></i> Back to Hotels
    </a>
    
    <div class="flex gap-3">
        <a href="{{ route('superadmin.hotels.edit', $hotel) }}" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg text-sm font-bold transition shadow-sm">
            Edit Details
        </a>
        
        <form action="{{ route('superadmin.impersonate', $hotel->id) }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold transition shadow-md flex items-center gap-2">
                <i class="fa-solid fa-user-secret"></i> Login as Hotel Admin
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Stat 1 -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fa-solid fa-coins text-5xl text-emerald-500"></i>
        </div>
        <p class="text-sm font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-wider">Total Revenue Generated</p>
        <h3 class="text-3xl font-black text-slate-800 dark:text-white">${{ number_format($totalRevenue / 100, 2) }}</h3> <!-- Assuming cents -->
        <p class="text-xs text-slate-400 mt-2">All time platform revenue from confirmed bookings.</p>
    </div>

    <!-- Stat 2 -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fa-solid fa-calendar-check text-5xl text-indigo-500"></i>
        </div>
        <p class="text-sm font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-wider">Total Bookings</p>
        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($totalBookings) }}</h3>
        <p class="text-xs text-slate-400 mt-2">Processed through the SaaS platform.</p>
    </div>

    <!-- Stat 3 -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border {{ $hotel->subscription_status == 'active' ? 'border-emerald-500/30' : 'border-rose-500/30' }} shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fa-solid fa-file-contract text-5xl text-blue-500"></i>
        </div>
        <p class="text-sm font-bold text-slate-500 dark:text-slate-400 mb-1 uppercase tracking-wider">Current Subscription</p>
        <h3 class="text-xl font-black text-slate-800 dark:text-white">{{ $hotel->subscriptionPlan->name ?? 'Free/Manual' }} Plan</h3>
        <p class="text-sm font-bold mt-1 text-{{ $hotel->subscription_status == 'active' ? 'emerald' : 'rose' }}-500 uppercase">{{ $hotel->subscription_status }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <h2 class="font-bold text-slate-800 dark:text-white">Hotel Information</h2>
        </div>
        <div class="p-6">
            <table class="w-full text-sm">
                <tr class="border-b dark:border-slate-700">
                    <td class="py-3 font-semibold text-slate-500 dark:text-slate-400 w-1/3">Name</td>
                    <td class="py-3 text-slate-800 dark:text-white font-bold">{{ $hotel->name }}</td>
                </tr>
                <tr class="border-b dark:border-slate-700">
                    <td class="py-3 font-semibold text-slate-500 dark:text-slate-400">Subdomain Path</td>
                    <td class="py-3 text-indigo-600 font-bold font-mono">
                        <a href="http://{{ $hotel->subdomain }}.{{ env('APP_DOMAIN', 'localhost') }}:8000" target="_blank">
                            {{ $hotel->subdomain }}.{{ env('APP_DOMAIN', 'localhost') }}
                        </a>
                    </td>
                </tr>
                <tr class="border-b dark:border-slate-700">
                    <td class="py-3 font-semibold text-slate-500 dark:text-slate-400">Contact Email</td>
                    <td class="py-3 text-slate-800 dark:text-white">{{ $hotel->email ?? 'N/A' }}</td>
                </tr>
                <tr class="border-b dark:border-slate-700">
                    <td class="py-3 font-semibold text-slate-500 dark:text-slate-400">Phone</td>
                    <td class="py-3 text-slate-800 dark:text-white">{{ $hotel->phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="py-3 font-semibold text-slate-500 dark:text-slate-400">Theme Engine</td>
                    <td class="py-3 text-slate-800 dark:text-white capitalize">{{ str_replace('-', ' ', $hotel->theme_name ?? 'Default Glassmorphism') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <h2 class="font-bold text-slate-800 dark:text-white">Active Branches</h2>
        </div>
        <div class="p-0">
            @if($hotel->branches->count() > 0)
                <ul class="divide-y dark:divide-slate-700">
                    @foreach($hotel->branches as $branch)
                    <li class="p-4 flex justify-between items-center hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                        <div>
                            <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $branch->name }}</p>
                            <p class="text-xs text-slate-500">{{ $branch->city }}, {{ $branch->country }}</p>
                        </div>
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded uppercase">Active</span>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="p-6 text-center text-slate-500 text-sm">
                    No branches setup yet.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
