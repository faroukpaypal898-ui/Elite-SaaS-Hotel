@extends('layouts.admin')

@section('title', 'Privacy & GDPR')

@section('content')
<div class="w-full">
    <div class="mb-10 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-3xl mb-6 shadow-xl shadow-emerald-100 dark:shadow-none">
            <i class="fa-solid fa-user-shield text-3xl"></i>
        </div>
        <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Privacy & Data Compliance</h1>
        <p class="text-slate-500 mt-2">Manage your hotel's privacy policy and data portability requests.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <!-- Policy Card -->
        <div class="bg-white dark:bg-slate-800 rounded-[32px] p-8 border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-file-contract text-xl"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-3">Privacy Policy</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">Customize the legal agreement that governs how your hotel collects and uses guest information.</p>
            
            <div class="space-y-3">
                <button class="w-full py-3 bg-slate-900 dark:bg-slate-700 text-white font-bold rounded-xl text-xs uppercase tracking-widest hover:opacity-90 transition">
                    Edit Policy
                </button>
                <div class="flex items-center justify-between px-2">
                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Current Status</span>
                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-md uppercase">Active</span>
                </div>
            </div>
        </div>

        <!-- Data Export Card -->
        <div class="bg-white dark:bg-slate-800 rounded-[32px] p-8 border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 bg-rose-50 dark:bg-rose-900/20 text-rose-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-download text-xl"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-3">Data Portability</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">Under GDPR, guests can request their personal data. Generate a standardized JSON export of all guest interactions.</p>
            
            <a href="{{ route('admin.privacy.download') }}" class="block w-full py-3 bg-rose-600 text-white text-center font-bold rounded-xl text-xs uppercase tracking-widest hover:bg-rose-700 shadow-lg shadow-rose-100 dark:shadow-none transition">
                Export My Data
            </a>
        </div>
    </div>

    <!-- Details Section -->
    <div class="bg-slate-900 rounded-[40px] p-10 text-white relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <h4 class="text-2xl font-black mb-8">GDPR Compliance Highlights</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <div class="flex gap-4">
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-trash-can text-indigo-300"></i>
                    </div>
                    <div>
                        <h5 class="font-bold text-sm mb-1">Right to Erasure</h5>
                        <p class="text-xs text-slate-400 leading-relaxed">Automatically anonymize guest data after 3 years of inactivity.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-lock text-indigo-300"></i>
                    </div>
                    <div>
                        <h5 class="font-bold text-sm mb-1">Encryption at Rest</h5>
                        <p class="text-xs text-slate-400 leading-relaxed">All sensitive guest identification documents are encrypted using AES-256.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
