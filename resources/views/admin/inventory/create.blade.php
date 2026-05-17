@extends('layouts.admin')

@section('title', 'Add Inventory Item')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 rounded-3xl mb-6 shadow-xl shadow-indigo-100 dark:shadow-none">
            <i class="fa-solid fa-boxes-stacked text-3xl"></i>
        </div>
        <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Register Supply Item</h1>
        <p class="text-slate-500 mt-2">Add a new asset or consumable to your hotel's inventory tracking.</p>
    </div>

    <form action="{{ route('admin.inventory.store') }}" method="POST">
        @csrf
        <div class="bg-white dark:bg-slate-800 rounded-[40px] p-10 border border-slate-100 dark:border-slate-700 shadow-sm space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Item Name -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Item Name</span>
                        <input type="text" name="name" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" placeholder="e.g. Single Origin Coffee Beans" required>
                    </label>
                </div>

                <!-- Category -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Category</span>
                        <select name="category" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                            <option value="">Select Category...</option>
                            <option value="Housekeeping">Housekeeping</option>
                            <option value="Food & Beverage">Food & Beverage</option>
                            <option value="Office Supplies">Office Supplies</option>
                            <option value="Linens & Bedding">Linens & Bedding</option>
                            <option value="Toiletries">Toiletries</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Unit -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Unit</span>
                        <input type="text" name="unit" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" placeholder="kg, pcs, liters" required>
                    </label>
                </div>

                <!-- Min Stock Level -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Alert Level (Min)</span>
                        <input type="number" name="min_stock_level" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" placeholder="10" required>
                    </label>
                </div>

                <!-- Current Stock -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Initial Stock</span>
                        <input type="number" name="current_stock" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" placeholder="100" required>
                    </label>
                </div>
            </div>

            <!-- Price -->
            <div class="space-y-2">
                <label class="block">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Last Purchase Price ($)</span>
                    <input type="number" step="0.01" name="last_purchase_price" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" placeholder="0.00">
                </label>
            </div>

            <div class="pt-6 border-t border-slate-50 dark:border-slate-700 flex gap-4">
                <a href="{{ route('admin.inventory.index') }}" class="flex-1 py-4 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-center font-black rounded-2xl uppercase tracking-widest text-xs hover:bg-slate-200 transition">
                    Cancel
                </a>
                <button type="submit" class="flex-1 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none uppercase tracking-widest text-xs transition-all active:scale-95">
                    Save Supply Item
                </button>
            </div>
        </div>
    </form>

    <div class="mt-8 bg-indigo-600 rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="flex gap-4 items-center">
            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-lightbulb text-amber-300"></i>
            </div>
            <div>
                <h4 class="font-bold text-sm">Pro Tip</h4>
                <p class="text-xs text-indigo-100 leading-relaxed">Defining an accurate 'Alert Level' ensures you never run out of critical supplies. The system will notify you automatically when stock falls below this number.</p>
            </div>
        </div>
    </div>
</div>
@endsection
