@extends('layouts.admin')

@section('title', 'Edit Pricing Rule')
@section('page_title', 'Edit Pricing Rule')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('admin.pricing-rules.index') }}" class="w-10 h-10 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-indigo-600 transition">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit: {{ $pricingRule->name }}</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Update your dynamic pricing trigger.</p>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 w-full">
    <form action="{{ route('admin.pricing-rules.update', $pricingRule) }}" method="POST" x-data="{ ruleType: '{{ old('type', $pricingRule->type) }}' }">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Rule Name -->
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Rule Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $pricingRule->name) }}" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
                @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Rule Type -->
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Rule Type <span class="text-rose-500">*</span></label>
                <select name="type" x-model="ruleType" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
                    <option value="season">Season (Date Range)</option>
                    <option value="weekend">Weekend</option>
                    <option value="occupancy">Occupancy Based</option>
                    <option value="special_event">Special Event / Manual</option>
                </select>
                @error('type') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Priority -->
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Priority Level <span class="text-rose-500">*</span></label>
                <input type="number" name="priority" value="{{ old('priority', $pricingRule->priority) }}" min="0" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
                @error('priority') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Active Status -->
            <div class="md:col-span-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pricingRule->is_active) ? 'checked' : '' }} class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Rule is Active</span>
                </label>
            </div>
        </div>

        <hr class="border-slate-100 dark:border-slate-700 my-6">

        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Adjustment Settings</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Adjustment Type -->
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Adjustment Type <span class="text-rose-500">*</span></label>
                <select name="adjustment_type" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
                    <option value="percentage" {{ old('adjustment_type', $pricingRule->adjustment_type) == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="fixed" {{ old('adjustment_type', $pricingRule->adjustment_type) == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                </select>
            </div>

            <!-- Adjustment Value -->
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Value <span class="text-rose-500">*</span></label>
                <input type="number" name="adjustment_value" value="{{ old('adjustment_value', $pricingRule->adjustment_value) }}" step="0.01" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
            </div>
        </div>

        <!-- Conditional Fields based on Rule Type -->
        <div x-show="ruleType === 'season' || ruleType === 'special_event'" class="mb-6 p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-100 dark:border-slate-700">
            <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-4"><i class="fa-solid fa-calendar mr-2 text-indigo-500"></i> Date Range</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $pricingRule->start_date) }}" class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $pricingRule->end_date) }}" class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white transition">
                </div>
            </div>
        </div>

        <div x-show="ruleType === 'occupancy'" class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/10 rounded-xl border border-emerald-100 dark:border-emerald-900/30">
            <h4 class="text-sm font-bold text-emerald-700 dark:text-emerald-400 mb-4"><i class="fa-solid fa-users mr-2"></i> Occupancy Thresholds</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-emerald-600 dark:text-emerald-500 mb-1">Min Occupancy (%)</label>
                    <input type="number" name="min_occupancy_percentage" value="{{ old('min_occupancy_percentage', $pricingRule->min_occupancy_percentage) }}" min="0" max="100" class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-emerald-200 dark:border-emerald-800 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 dark:text-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-emerald-600 dark:text-emerald-500 mb-1">Max Occupancy (%)</label>
                    <input type="number" name="max_occupancy_percentage" value="{{ old('max_occupancy_percentage', $pricingRule->max_occupancy_percentage) }}" min="0" max="100" class="w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-emerald-200 dark:border-emerald-800 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 dark:text-white transition">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('admin.pricing-rules.index') }}" class="px-6 py-2.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold rounded-xl hover:bg-slate-200 dark:hover:bg-slate-600 transition">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-sm shadow-indigo-600/30 transition">Update Rule</button>
        </div>
    </form>
</div>
@endsection
