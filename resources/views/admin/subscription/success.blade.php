@extends('layouts.admin')

@section('title', __('subscription.subscription_success'))

@section('content')
<div class="w-full py-12">
    <div class="bg-white dark:bg-slate-800 rounded-[3rem] shadow-2xl border border-slate-100 dark:border-slate-700 overflow-hidden text-center">
        <div class="bg-emerald-500 p-12 text-white">
            <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-check text-4xl"></i>
            </div>
            <h1 class="text-4xl font-black uppercase tracking-tight">{{ __('subscription.subscription_success') }}!</h1>
            <p class="text-emerald-50 text-sm mt-2 font-bold uppercase tracking-widest">{{ __('subscription.upgrade_to', ['plan' => $plan->name]) }}</p>
        </div>
        
        <div class="p-12 space-y-8">
            <div class="space-y-2">
                <p class="text-slate-500 dark:text-slate-400 leading-relaxed text-lg">
                    {!! __('subscription.plan_activated', ['plan' => $plan->name]) !!}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="p-6 bg-slate-50 dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-700">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">{{ __('subscription.new_room_limit') }}</div>
                    <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $plan->max_rooms }}</div>
                </div>
                <div class="p-6 bg-slate-50 dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-700">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">{{ __('subscription.new_branch_limit') }}</div>
                    <div class="text-2xl font-black text-slate-800 dark:text-white">{{ $plan->max_branches }}</div>
                </div>
            </div>

            <div class="pt-4 flex flex-col space-y-4">
                <a href="{{ route('admin.dashboard') }}" class="w-full py-5 bg-slate-900 dark:bg-primary text-white font-black rounded-2xl uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all">
                    {{ __('subscription.back_to_dashboard') }}
                </a>
                <a href="{{ route('admin.subscription.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-all uppercase tracking-widest">
                    {{ __('subscription.view_subscription_details') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
