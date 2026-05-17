@extends('layouts.superadmin')

@section('title', 'Edit Broadcast')
@section('page_title', 'Update Universal Message')

@section('content')
<div class="w-full">
    <div class="mb-8">
        <a href="{{ route('superadmin.broadcasts.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i>
            Back to List
        </a>
        <h1 class="text-3xl font-black text-slate-800 dark:text-white mt-4 uppercase tracking-tighter">Edit Announcement</h1>
    </div>

    <form action="{{ route('superadmin.broadcasts.update', $broadcast) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Left Column: Content --}}
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Announcement Title</label>
                            <input type="text" name="title" value="{{ $broadcast->title }}" required 
                                class="w-full px-5 py-4 rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Message Body (Supports HTML)</label>
                            <textarea name="message" rows="6" required 
                                class="w-full px-5 py-4 rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all text-sm leading-relaxed">{{ $broadcast->message }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <h3 class="text-xs font-black uppercase tracking-widest text-slate-800 dark:text-white mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-link text-indigo-500"></i>
                        Action Button (Optional)
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Button Label</label>
                            <input type="text" name="link_label" value="{{ $broadcast->link_label }}" placeholder="e.g. Learn More" 
                                class="w-full px-4 py-3 rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all text-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Target URL</label>
                            <input type="url" name="link_url" value="{{ $broadcast->link_url }}" placeholder="https://..." 
                                class="w-full px-4 py-3 rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-2 focus:ring-indigo-500 transition-all text-sm">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Settings --}}
            <div class="space-y-6">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Priority Level</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition">
                                    <input type="radio" name="type" value="info" {{ $broadcast->type === 'info' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Information</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition">
                                    <input type="radio" name="type" value="warning" {{ $broadcast->type === 'warning' ? 'checked' : '' }} class="text-amber-600 focus:ring-amber-500">
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Warning</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition">
                                    <input type="radio" name="type" value="danger" {{ $broadcast->type === 'danger' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Critical</span>
                                </label>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-50 dark:border-slate-700">
                            <label class="flex items-center justify-between cursor-pointer group">
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Allow User to Dismiss</span>
                                <input type="checkbox" name="is_dismissible" value="1" {{ $broadcast->is_dismissible ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                            </label>
                            <label class="flex items-center justify-between cursor-pointer group mt-4">
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Active Status</span>
                                <input type="checkbox" name="is_active" value="1" {{ $broadcast->is_active ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-indigo-600 p-8 rounded-3xl shadow-xl shadow-indigo-200 dark:shadow-none">
                    <button type="submit" class="w-full py-4 bg-white text-indigo-600 font-black uppercase tracking-widest rounded-xl hover:bg-slate-50 transition shadow-sm">
                        Update Broadcast
                    </button>
                    <p class="text-[10px] text-white/70 text-center mt-4">Changes will be reflected instantly for all tenants.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
