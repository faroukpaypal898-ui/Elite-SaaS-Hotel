@extends('layouts.superadmin')
@section('title', 'New Article')
@section('page_title', 'Knowledge Base')

@section('content')
<div class="mb-6">
    <a href="{{ route('superadmin.knowledge-base.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white flex items-center gap-2 group transition">
        <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Back to Articles
    </a>
</div>

<form action="{{ route('superadmin.knowledge-base.store') }}" method="POST" class="max-w-4xl">
    @csrf
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden mb-6">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-700/20">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Article Details</h2>
        </div>
        <div class="p-6 space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. How to set up room pricing" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                @error('title') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Category</label>
                    <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                        <option value="general">General</option>
                        <option value="getting-started">Getting Started</option>
                        <option value="billing">Billing & Plans</option>
                        <option value="rooms">Room Management</option>
                        <option value="bookings">Bookings</option>
                        <option value="settings">Settings & Config</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Content</label>
                <textarea name="content" rows="12" required placeholder="Write your article content here..." class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-mono text-sm">{{ old('content') }}</textarea>
                @error('content') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_published" id="is_published" value="1" checked class="w-5 h-5 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                <label for="is_published" class="text-sm font-bold text-slate-700 dark:text-slate-300">Publish immediately (visible to all tenants)</label>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none">
            Publish Article
        </button>
        <a href="{{ route('superadmin.knowledge-base.index') }}" class="px-5 py-3 text-slate-500 hover:text-slate-800 font-bold transition">Cancel</a>
    </div>
</form>
@endsection
