@extends('layouts.superadmin')
@section('title', 'Theme Library')
@section('page_title', 'Theme Management')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h1 class="text-2xl font-black text-slate-800 dark:text-white">Theme Library</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage global UI presets and aesthetic configurations for all tenants.</p>
        </div>
        
        @include('partials.search-bar', ['placeholder' => 'Search themes...'])
    </div>
    <button class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none">
        <i class="fa-solid fa-plus mr-2"></i> Add Custom Theme
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach($themes as $theme)
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden group hover:shadow-xl transition-all duration-500 hover:-translate-y-1">
        {{-- Preview Area --}}
        <div class="h-32 relative overflow-hidden flex items-center justify-center" style="background-color: {{ $theme->sidebar_color }}">
            {{-- Mockup --}}
            <div class="w-24 h-16 bg-white dark:bg-slate-900 rounded-lg shadow-2xl border border-slate-700/50 p-2 overflow-hidden">
                <div class="w-full h-1 rounded-full mb-2" style="background-color: {{ $theme->primary_color }}"></div>
                <div class="flex gap-1 mb-1">
                    <div class="w-full h-1 bg-slate-100 dark:bg-slate-800 rounded"></div>
                    <div class="w-1/2 h-1 bg-slate-100 dark:bg-slate-800 rounded"></div>
                </div>
                <div class="w-3/4 h-1 bg-slate-100 dark:bg-slate-800 rounded"></div>
            </div>
            
            @if($theme->is_premium)
            <span class="absolute top-3 right-3 px-2 py-1 rounded-full bg-amber-400 text-[8px] font-black text-amber-900 uppercase tracking-widest shadow-lg">Premium</span>
            @endif
        </div>

        <div class="p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="font-black text-slate-800 dark:text-white">{{ $theme->name }}</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $theme->font_family }}</p>
                </div>
                <form action="{{ route('superadmin.themes.toggle', $theme) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-10 h-6 rounded-full relative transition-colors {{ $theme->is_active ? 'bg-indigo-500' : 'bg-slate-200 dark:bg-slate-700' }}">
                        <div class="absolute top-1 left-1 w-4 h-4 rounded-full bg-white shadow-sm transition-transform {{ $theme->is_active ? 'translate-x-4' : '' }}"></div>
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-2 mb-6">
                <div class="w-6 h-6 rounded-lg shadow-inner" style="background-color: {{ $theme->primary_color }}" title="Primary"></div>
                <div class="w-6 h-6 rounded-lg shadow-inner" style="background-color: {{ $theme->secondary_color }}" title="Secondary"></div>
                <div class="w-6 h-6 rounded-lg shadow-inner border border-slate-100 dark:border-slate-600" style="background-color: {{ $theme->sidebar_color }}" title="Sidebar"></div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-[10px] font-black {{ $theme->is_active ? 'text-emerald-500' : 'text-slate-400' }} uppercase">
                    {{ $theme->is_active ? 'Available' : 'Disabled' }}
                </span>
                <button class="text-[10px] font-black text-slate-400 hover:text-indigo-600 uppercase transition">
                    Edit Visuals
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
