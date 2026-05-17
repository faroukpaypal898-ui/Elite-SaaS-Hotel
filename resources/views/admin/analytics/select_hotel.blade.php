@extends('layouts.admin')

@section('title', 'Select Hotel - Analytics')

@section('content')
<div class="max-w-4xl mx-auto py-20 text-center">
    <div class="bg-white dark:bg-slate-800 rounded-[3rem] p-12 shadow-2xl border border-slate-100 dark:border-slate-700">
        <div class="w-24 h-24 bg-indigo-50 dark:bg-indigo-900/30 rounded-full flex items-center justify-center mx-auto mb-8">
            <i class="fa-solid fa-hotel text-4xl text-indigo-600 dark:text-indigo-400"></i>
        </div>
        <h1 class="text-3xl font-black text-slate-800 dark:text-white uppercase tracking-tight mb-4">Hotel Context Required</h1>
        <p class="text-slate-500 dark:text-slate-400 text-lg leading-relaxed mb-10 max-w-lg mx-auto">
            You are logged in as a <strong>Super Admin</strong>. To view business intelligence data for a specific hotel, please select one from the platform management dashboard.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('superadmin.hotels.index') }}" class="px-10 py-5 bg-indigo-600 hover:bg-black text-white font-black rounded-2xl uppercase tracking-widest transition-all shadow-lg hover:scale-[1.05]">
                Manage Hotels
            </a>
            <a href="{{ route('superadmin.analytics') }}" class="px-10 py-5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-black rounded-2xl uppercase tracking-widest transition-all hover:bg-slate-200 dark:hover:bg-slate-600">
                Platform Analytics
            </a>
        </div>
    </div>
</div>
@endsection
