@extends('layouts.admin')

@section('title', 'Restaurant Management')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Gastronomy & Dining</h1>
            <p class="text-slate-500 mt-2">Manage your hotel's culinary outlets, menus, and table services.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.restaurant.orders.kds') }}" class="bg-slate-900 dark:bg-slate-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:opacity-90 transition flex items-center gap-2 shadow-lg">
                <i class="fa-solid fa-desktop"></i> KDS View
            </a>
            <a href="{{ route('admin.restaurant.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-100 dark:shadow-none transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> New Outlet
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50 dark:bg-orange-900/10 rounded-full blur-2xl group-hover:bg-orange-500/20 transition-all"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Outlets</p>
            <h4 class="text-4xl font-black text-slate-800 dark:text-white">{{ $restaurants->count() }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 dark:bg-indigo-900/10 rounded-full blur-2xl group-hover:bg-indigo-500/20 transition-all"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Active Orders</p>
            <h4 class="text-4xl font-black text-slate-800 dark:text-white">{{ $activeOrdersCount }}</h4>
        </div>
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 dark:bg-emerald-900/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Daily Revenue</p>
            <h4 class="text-4xl font-black text-slate-800 dark:text-white">${{ number_format($dailyRevenue, 2) }}</h4>
        </div>
    </div>

    <!-- Restaurants Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($restaurants as $restaurant)
        <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden group hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
            <div class="relative h-48 bg-slate-100 dark:bg-slate-900 overflow-hidden">
                @if($restaurant->image)
                    <img src="{{ asset($restaurant->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $restaurant->name }}">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white">
                        <i class="fa-solid fa-utensils text-5xl opacity-30"></i>
                    </div>
                @endif
                <div class="absolute top-6 right-6">
                    <span class="px-3 py-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm {{ $restaurant->is_active ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $restaurant->is_active ? 'Online' : 'Closed' }}
                    </span>
                </div>
            </div>
            
            <div class="p-8">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white group-hover:text-indigo-600 transition-colors">{{ $restaurant->name }}</h3>
                        <p class="text-sm text-slate-400 font-bold uppercase tracking-widest">{{ $restaurant->type }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 mb-8 text-xs font-bold text-slate-500">
                    <div class="flex items-center gap-1">
                        <i class="fa-solid fa-utensils text-indigo-400"></i>
                        {{ $restaurant->menu_items_count }} Items
                    </div>
                    <div class="flex items-center gap-1">
                        <i class="fa-solid fa-star text-amber-400"></i>
                        4.8 Rating
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.restaurant.menu.index', $restaurant) }}" class="flex items-center justify-center gap-2 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all">
                        <i class="fa-solid fa-book-open"></i> Menu
                    </a>
                    <a href="{{ route('admin.restaurant.edit', $restaurant) }}" class="flex items-center justify-center gap-2 bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-200 transition-all">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full text-slate-300 mb-6">
                <i class="fa-solid fa-utensils text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">No Restaurants Registered</h3>
            <p class="text-slate-400 mt-2 mb-8">Start by adding your first dining outlet or bar.</p>
            <a href="{{ route('admin.restaurant.create') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-3xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100 transition-all active:scale-95">
                Register Outlet
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection
