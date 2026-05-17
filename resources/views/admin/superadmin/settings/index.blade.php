@extends('layouts.superadmin')
@section('title', 'Platform Branding')
@section('page_title', 'White-label Settings')

@section('content')
<div class="w-full">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 dark:text-white">Platform Branding</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Configure global white-label settings that apply to the entire SaaS platform.</p>
    </div>

    <form action="{{ route('superadmin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        
        {{-- General Identity --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-700/20">
                <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-id-card text-indigo-500"></i> Platform Identity
                </h3>
            </div>
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2">Site Name</label>
                        <input type="text" name="platform_site_name" value="{{ $settings['platform_site_name'] ?? 'Elite SaaS' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2">Support Email</label>
                        <input type="email" name="platform_support_email" value="{{ $settings['platform_support_email'] ?? 'support@elitesaas.com' }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-bold">
                    </div>
                </div>
            </div>
        </div>

        {{-- Visual Assets --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-700/20">
                <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-images text-indigo-500"></i> Platform Assets
                </h3>
            </div>
            <div class="p-8 space-y-6">
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2">Global Platform Logo (URL)</label>
                    <div class="flex items-center gap-4">
                        <input type="text" name="platform_logo" value="{{ $settings['platform_logo'] ?? '' }}" placeholder="Ex: https://cdn.com/logo.png" class="flex-1 px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-mono text-xs">
                        @if(!empty($settings['platform_logo']))
                        <div class="w-12 h-12 rounded-xl border border-slate-100 bg-slate-50 dark:bg-slate-900 flex items-center justify-center p-2">
                            <img src="{{ $settings['platform_logo'] }}" class="max-h-full max-w-full">
                        </div>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2">Login Page Background (URL)</label>
                    <input type="text" name="platform_login_bg" value="{{ $settings['platform_login_bg'] ?? '' }}" placeholder="Ex: https://images.unsplash.com/..." class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-mono text-xs">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2">Global Footer Text</label>
                    <textarea name="platform_footer_text" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-medium">{{ $settings['platform_footer_text'] ?? '© 2026 Elite SaaS Platform. All rights reserved.' }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="submit" class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl transition shadow-xl shadow-indigo-200 dark:shadow-none uppercase tracking-widest text-xs">
                Save White-label Settings
            </button>
        </div>
    </form>
</div>
@endsection
