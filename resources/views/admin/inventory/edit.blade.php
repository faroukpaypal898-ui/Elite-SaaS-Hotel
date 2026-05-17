@extends('layouts.admin')

@section('title', 'Edit Inventory Item')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="mb-10 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-amber-100 dark:bg-amber-900/30 text-amber-600 rounded-3xl mb-6 shadow-xl shadow-amber-100 dark:shadow-none">
            <i class="fa-solid fa-pen-to-square text-3xl"></i>
        </div>
        <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Modify Asset Details</h1>
        <p class="text-slate-500 mt-2">Update information for: <span class="font-bold text-indigo-500">{{ $item->name }}</span></p>
    </div>

    <form action="{{ route('admin.inventory.update', $item) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="bg-white dark:bg-slate-800 rounded-[40px] p-10 border border-slate-100 dark:border-slate-700 shadow-sm space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Item Name -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Item Name</span>
                        <input type="text" name="name" value="{{ $item->name }}" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                    </label>
                </div>

                <!-- Category -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Category</span>
                        <select name="category" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                            @foreach(['Housekeeping', 'Food & Beverage', 'Office Supplies', 'Linens & Bedding', 'Toiletries', 'Maintenance'] as $cat)
                                <option value="{{ $cat }}" {{ $item->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Unit -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Unit</span>
                        <input type="text" name="unit" value="{{ $item->unit }}" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                    </label>
                </div>

                <!-- Min Stock Level -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Alert Level (Min)</span>
                        <input type="number" name="min_stock_level" value="{{ $item->min_stock_level }}" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                    </label>
                </div>

                <!-- Current Stock -->
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Current Stock</span>
                        <input type="number" name="current_stock" value="{{ $item->current_stock }}" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                    </label>
                </div>
            </div>

            <!-- Price -->
            <div class="space-y-2">
                <label class="block">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Last Purchase Price ($)</span>
                    <input type="number" step="0.01" name="last_purchase_price" value="{{ $item->last_purchase_price }}" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500">
                </label>
            </div>

            <div class="pt-6 border-t border-slate-50 dark:border-slate-700 flex gap-4">
                <a href="{{ route('admin.inventory.index') }}" class="flex-1 py-4 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-center font-black rounded-2xl uppercase tracking-widest text-xs hover:bg-slate-200 transition">
                    Cancel
                </a>
                <button type="submit" class="flex-1 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none uppercase tracking-widest text-xs transition-all active:scale-95">
                    Update Supply Item
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
