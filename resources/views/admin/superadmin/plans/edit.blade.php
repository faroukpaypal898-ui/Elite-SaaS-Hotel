@extends('layouts.superadmin')

@section('title', 'Edit Subscription Plan')
@section('page_title', 'Edit Plan')

@section('content')
<div class="mb-6">
    <a href="{{ route('superadmin.plans.index') }}" class="text-slate-400 hover:text-indigo-600 transition text-sm flex items-center gap-2">
        <i class="fa-solid fa-arrow-left"></i> Back to Plans
    </a>
</div>

<div class="max-w-2xl">
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <h2 class="font-bold text-slate-800 dark:text-white">Edit Subscription Plan</h2>
            <p class="text-xs text-slate-400 mt-0.5">Update pricing or limits for this plan.</p>
        </div>
        <form action="{{ route('superadmin.plans.update', $plan) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            
            @if($errors->any())
            <div class="bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-700/30 text-rose-600 dark:text-rose-400 rounded-xl px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Plan Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $plan->name) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Description</label>
                <textarea name="description" rows="2"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ old('description', $plan->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Monthly Price (USD) <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-slate-400 text-sm font-bold">$</span>
                        <input type="number" name="price_monthly" value="{{ old('price_monthly', $plan->price_monthly) }}" step="0.01" min="0" required
                            class="w-full pl-7 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Yearly Price (USD) <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-slate-400 text-sm font-bold">$</span>
                        <input type="number" name="price_yearly" value="{{ old('price_yearly', $plan->price_yearly) }}" step="0.01" min="0" required
                            class="w-full pl-7 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Max Rooms <span class="text-rose-500">*</span></label>
                    <input type="number" name="max_rooms" value="{{ old('max_rooms', $plan->max_rooms) }}" min="1" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Max Branches <span class="text-rose-500">*</span></label>
                    <input type="number" name="max_branches" value="{{ old('max_branches', $plan->max_branches) }}" min="1" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <div class="flex items-center gap-3 p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $plan->is_active) ? 'checked' : '' }}>
                    <div class="w-10 h-6 bg-slate-300 dark:bg-slate-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
                <div>
                    <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Active</p>
                    <p class="text-xs text-slate-400">Hotels can be assigned to this plan when active.</p>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl font-bold text-sm transition shadow">
                    <i class="fa-solid fa-save mr-2"></i> Save Changes
                </button>
                <a href="{{ route('superadmin.plans.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-xl font-bold text-sm transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
