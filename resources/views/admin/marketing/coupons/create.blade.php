@extends('layouts.admin')

@section('title', 'New Coupon')
@section('page_title', 'Create Promo Code')

@section('content')
<div class="w-full">
    <div class="bg-white dark:bg-slate-800 rounded-3xl border dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="p-8 border-b dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
            <h3 class="text-xl font-black text-slate-800 dark:text-white uppercase tracking-tight">Campaign Details</h3>
            <p class="text-slate-500 text-xs font-bold mt-1 uppercase tracking-widest">Setup your discount parameters</p>
        </div>
        
        <form action="{{ route('admin.marketing.coupons.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Coupon Code</label>
                    <input type="text" name="code" placeholder="SUMMER2024" required class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border-transparent focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 transition uppercase font-black text-slate-800 dark:text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Discount Type</label>
                    <select name="type" required class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border-transparent focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 transition font-bold text-slate-800 dark:text-white">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount ($)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Discount Value</label>
                    <input type="number" step="0.01" name="value" required class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border-transparent focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 transition font-black text-slate-800 dark:text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Min. Purchase Amount</label>
                    <input type="number" step="0.01" name="min_purchase" value="0" required class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border-transparent focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 transition font-black text-slate-800 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Expiry Date (Optional)</label>
                    <input type="date" name="expires_at" class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border-transparent focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 transition font-bold text-slate-800 dark:text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Usage Limit (Total)</label>
                    <input type="number" name="usage_limit" placeholder="e.g. 100" class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border-transparent focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-indigo-500 transition font-black text-slate-800 dark:text-white">
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-emerald-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    Launch Campaign
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
