@extends('layouts.admin')

@section('title', __('laundry.create_commercial_batch'))

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <p class="text-sm text-slate-400 font-medium uppercase tracking-wider">{{ __('laundry.outsourced_commercial_batches') }}</p>
            <h1 class="text-2xl font-bold text-white">{{ __('laundry.dispatch_batch') }}</h1>
        </div>
        <a href="{{ route('admin.laundry.index') }}" class="px-4 py-2 bg-white text-slate-600 font-bold rounded-lg border border-slate-200 shadow-sm hover:bg-slate-50 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> {{ __('common.back') ?? 'Back' }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 bg-primary/5">
            <div class="flex gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">{{ __('laundry.create_commercial_batch') }}</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ __('laundry.batch_details') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.laundry.store-batch') }}" method="POST" class="p-6 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Vendor Info -->
                <div class="space-y-4 md:col-span-2">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-2">{{ __('laundry.vendor') }}</h3>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('laundry.laundry_vendor_name') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="vendor_name" required placeholder="{{ __('e.g. Elite Commercial Cleaners Ltd.') }}"
                            class="w-full p-4 border-slate-200 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white rounded-2xl focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm transition-all">
                    </div>
                </div>

                <!-- Batch Details -->
                <div class="space-y-4 md:col-span-2 mt-4">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-2">{{ __('laundry.batch_details') }}</h3>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('laundry.item_count') }} <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-layer-group text-slate-400"></i>
                        </div>
                        <input type="number" name="item_count" required min="1" placeholder="{{ __('e.g. 250') }}"
                            class="w-full pl-12 p-4 border-slate-200 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white rounded-2xl focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('laundry.estimated_cost') }} ($)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-dollar-sign text-slate-400"></i>
                        </div>
                        <input type="number" name="estimated_cost" step="0.01" min="0" placeholder="0.00"
                            class="w-full pl-12 p-4 border-slate-200 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white rounded-2xl focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('laundry.expected_delivery') }} <span class="text-rose-500">*</span></label>
                    <input type="date" name="expected_delivery" required min="{{ date('Y-m-d') }}"
                        class="w-full p-4 border-slate-200 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white rounded-2xl focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm transition-all">
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.notes') ?? 'Notes' }}</label>
                    <textarea name="notes" rows="4" placeholder="..."
                        class="w-full p-4 border-slate-200 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white rounded-2xl focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm transition-all"></textarea>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 dark:border-slate-700 flex justify-end gap-3">
                <a href="{{ route('admin.laundry.index') }}" class="px-6 py-2.5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl hover:bg-slate-200 transition">{{ __('laundry.cancel') }}</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition flex items-center gap-2">
                    <i class="fa-solid fa-truck-arrow-right"></i> {{ __('laundry.dispatch_now') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
