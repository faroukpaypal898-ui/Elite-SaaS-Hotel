@extends('layouts.admin')

@section('title', 'Open New Ticket')
@section('page_title', 'Help & Support')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.support.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white flex items-center gap-2 group transition">
        <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
        Back to Support Center
    </a>
</div>

<div class="w-full">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-700/20">
            <h2 class="text-xl font-bold text-slate-800 dark:text-white">Tell us how we can help</h2>
            <p class="text-sm text-slate-500 mt-1">Please provide as much detail as possible so our elite support team can assist you.</p>
        </div>

        <form action="{{ route('admin.support.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Category</label>
                    <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all outline-none">
                        <option value="general">General Inquiry</option>
                        <option value="technical">Technical Issue</option>
                        <option value="billing">Billing & Subscription</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Priority Level</label>
                    <select name="priority" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all outline-none">
                        <option value="low">Low - General Question</option>
                        <option value="medium" selected>Medium - Minor Problem</option>
                        <option value="high">High - Critical Issue</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Subject</label>
                <input type="text" name="subject" required placeholder="e.g. Issues with room variant pricing" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all outline-none">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Detailed Description</label>
                <textarea name="description" rows="6" required placeholder="Explain your problem or question in detail..." class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all outline-none"></textarea>
            </div>

            <div class="pt-4 flex items-center justify-between gap-4">
                <p class="text-xs text-slate-400 max-w-xs">By submitting this ticket, you agree to our platform support terms. Responses typically occur within 24 hours.</p>
                <button type="submit" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none whitespace-nowrap">
                    Submit Support Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
