@extends('layouts.admin')

@section('title', __('subscription.subscription_plans'))
@section('page_title', __('subscription.manage_subscription'))

@section('content')
<div class="w-full">
    
    {{-- Current Plan Status --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-slate-700 overflow-hidden mb-12 transition-all hover:shadow-2xl">
        <div class="bg-gradient-to-r from-slate-800 to-black p-8 text-white flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 bg-primary text-white text-[10px] font-black uppercase tracking-widest rounded-full">{{ __('subscription.current_plan') }}</span>
                    <h3 class="text-3xl font-black">{{ $currentPlan->name ?? __('subscription.no_plan_active') }}</h3>
                </div>
                <p class="text-slate-400 text-sm font-medium">{!! __('subscription.subscription_status', ['status' => '<span class="text-emerald-400 font-bold uppercase tracking-tighter">' . $hotel->subscription_status . '</span>']) !!}</p>
            </div>
            
            <div class="flex gap-4">
                <div class="bg-slate-700/50 rounded-2xl p-4 border border-slate-600">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">{{ __('subscription.room_usage') }}</div>
                    <div class="text-xl font-black">{{ $hotel->rooms()->count() }} / {{ $hotel->maxRooms() }}</div>
                </div>
                <div class="bg-slate-700/50 rounded-2xl p-4 border border-slate-600">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">{{ __('subscription.branch_usage') }}</div>
                    <div class="text-xl font-black">{{ $hotel->branches()->count() }} / {{ $hotel->maxBranches() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pricing Grid --}}
    <div class="text-center mb-12 space-y-4">
        <h2 class="text-4xl font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ __('subscription.choice_of_power') }}</h2>
        <p class="text-slate-500 dark:text-slate-400">{{ __('subscription.pricing_desc') }}</p>
        
        <div class="inline-flex items-center p-1 bg-slate-100 dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700">
            <button class="px-6 py-2 rounded-xl text-sm font-bold bg-white dark:bg-slate-800 shadow-sm text-slate-800 dark:text-white" id="monthly-btn">{{ __('subscription.monthly') }}</button>
            <button class="px-6 py-2 rounded-xl text-sm font-bold text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 transition-all" id="yearly-btn">{{ __('subscription.yearly_save') }}</button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        @foreach($plans as $plan)
        @php
            $isCurrent = ($currentPlan && $currentPlan->id == $plan->id);
            $isPro = str_contains(strtolower($plan->name), 'pro') || str_contains(strtolower($plan->name), 'enterprise');
        @endphp
        <div class="relative bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl border {{ $isCurrent ? 'border-primary ring-4 ring-primary/20 scale-105 z-10' : 'border-slate-100 dark:border-slate-700' }} overflow-hidden flex flex-col transition-all hover:translate-y-[-10px] hover:shadow-2xl">
            @if($isCurrent)
                <div class="absolute top-6 right-6">
                    <span class="bg-primary text-white text-[10px] font-black uppercase px-3 py-1 rounded-full">{{ __('subscription.active_now') }}</span>
                </div>
            @endif

            <div class="p-10 flex-1 space-y-8">
                <div>
                    <h3 class="text-2xl font-black text-slate-800 dark:text-white uppercase tracking-tighter">{{ $plan->name }}</h3>
                    <p class="text-slate-500 text-sm mt-2 leading-relaxed">{{ $plan->description }}</p>
                </div>

                <div class="flex items-center baseline gap-1">
                    <span class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter">$</span>
                    <span class="text-6xl font-black text-slate-900 dark:text-white tracking-tighter price-display" data-monthly="{{ number_format($plan->price_monthly, 0) }}" data-yearly="{{ number_format($plan->price_yearly / 12, 0) }}">{{ number_format($plan->price_monthly, 0) }}</span>
                    <span class="text-slate-400 font-bold">{{ __('subscription.per_month') }}</span>
                </div>

                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="font-bold">{{ __('subscription.up_to_rooms', ['count' => $plan->max_rooms]) }}</span>
                    </li>
                    <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="font-bold">{{ __('subscription.up_to_branches', ['count' => $plan->max_branches]) }}</span>
                    </li>
                    <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="font-bold">{{ __('subscription.custom_theming') }}</span>
                    </li>
                    @if($isPro)
                    <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                        <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                            <i class="fa-solid fa-star text-[10px]"></i>
                        </div>
                        <span class="font-bold">{{ __('subscription.priority_support') }}</span>
                    </li>
                    @endif
                </ul>
            </div>

            <div class="p-10 bg-slate-50 dark:bg-slate-900/50">
                @if($isCurrent)
                    <button disabled class="w-full py-5 bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400 font-black rounded-2xl uppercase tracking-widest cursor-not-allowed">
                        {{ __('subscription.already_subscribed') }}
                    </button>
                @else
                    <button onclick="openPaymentModal({{ $plan->id }}, '{{ $plan->name }}')" class="w-full py-5 {{ $isPro ? 'bg-indigo-600 hover:bg-black' : 'bg-slate-800 hover:bg-black' }} text-white font-black rounded-2xl uppercase tracking-widest transition-all shadow-lg hover:scale-[1.05] active:scale-[0.95]">
                        {{ __('subscription.choose_plan', ['plan' => $plan->name]) }}
                    </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

</div>

{{-- Payment Modal --}}
<div id="payment-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closePaymentModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
        <div class="inline-block align-middle bg-white dark:bg-slate-800 rounded-[3rem] ltr:text-left rtl:text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-100 dark:border-slate-700">
            <div class="bg-gradient-to-r from-primary to-primary-hover p-10 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-black uppercase tracking-tight" id="modal-plan-name">{{ __('subscription.upgrade_plan') }}</h3>
                        <p class="text-white/80 text-sm mt-1 uppercase font-bold tracking-widest">{{ __('subscription.select_payment') }}</p>
                    </div>
                    <button onclick="closePaymentModal()" class="text-white/50 hover:text-white transition-all text-2xl">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-10 space-y-8">
                <form action="" method="POST" id="checkout-form">
                    @csrf
                    <input type="hidden" name="interval" id="checkout-interval" value="monthly">
                    
                    <div class="grid grid-cols-1 gap-4">
                        @forelse($gateways as $gateway)
                        <label class="relative flex items-center p-6 border-2 border-slate-100 dark:border-slate-700 rounded-3xl cursor-pointer hover:border-primary transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" name="gateway" value="{{ $gateway->name }}" class="sr-only peer" required>
                            <div class="flex items-center gap-4 w-full">
                                <div class="text-3xl text-slate-800 dark:text-white">
                                    @if($gateway->name == 'stripe') <i class="fab fa-stripe"></i>
                                    @else <i class="fab fa-paypal"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="font-black text-slate-800 dark:text-white uppercase tracking-tight">{{ $gateway->display_name }}</div>
                                    <div class="text-xs text-slate-400 font-bold uppercase">{{ __('subscription.fast_secure') }}</div>
                                </div>
                                <div class="hidden peer-checked:block text-primary text-xl">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                            </div>
                        </label>
                        @empty
                        <div class="p-8 text-center bg-rose-50 dark:bg-rose-900/20 rounded-3xl border border-rose-100 dark:border-rose-800">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500 text-3xl mb-4"></i>
                            <p class="text-sm font-bold text-rose-800 dark:text-rose-300 uppercase tracking-tight">{{ __('subscription.no_gateways') }}</p>
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-2">{{ __('subscription.contact_admin_gateways') }}</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="mt-10">
                        <button type="submit" class="w-full py-5 bg-slate-900 dark:bg-primary text-white font-black rounded-2xl uppercase tracking-[0.2em] shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all disabled:opacity-50 disabled:cursor-not-allowed" {{ $gateways->isEmpty() ? 'disabled' : '' }}>
                            {{ __('subscription.confirm_pay') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentInterval = 'monthly';

    document.getElementById('monthly-btn').addEventListener('click', function() {
        toggleInterval('monthly', this);
    });

    document.getElementById('yearly-btn').addEventListener('click', function() {
        toggleInterval('yearly', this);
    });

    function toggleInterval(interval, btn) {
        currentInterval = interval;
        document.getElementById('checkout-interval').value = interval;
        
        // Update price displays
        document.querySelectorAll('.price-display').forEach(el => {
            el.innerHTML = interval === 'monthly' ? el.dataset.monthly : el.dataset.yearly;
        });

        // Update buttons
        document.getElementById('monthly-btn').className = 'px-6 py-2 rounded-xl text-sm font-bold transition-all ' + (interval === 'monthly' ? 'bg-white dark:bg-slate-800 shadow-sm text-slate-800 dark:text-white' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300');
        document.getElementById('yearly-btn').className = 'px-6 py-2 rounded-xl text-sm font-bold transition-all ' + (interval === 'yearly' ? 'bg-white dark:bg-slate-800 shadow-sm text-slate-800 dark:text-white' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300');
    }

    function openPaymentModal(planId, planName) {
        let upgradeText = "{{ __('subscription.upgrade_to', ['plan' => ':plan']) }}";
        document.getElementById('modal-plan-name').innerText = upgradeText.replace(':plan', planName);
        document.getElementById('checkout-form').action = "{{ route('admin.subscription.checkout', ':id') }}".replace(':id', planId);
        document.getElementById('payment-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePaymentModal() {
        document.getElementById('payment-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endpush
@endsection
