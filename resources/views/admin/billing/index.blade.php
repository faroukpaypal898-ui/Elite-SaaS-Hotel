@extends('layouts.admin')

@section('title', 'Plans & Billing')

@section('content')
<div class="w-full space-y-8">

    {{-- ── Flash Messages ── --}}
    @if(session('success'))
    <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 px-5 py-4 rounded-2xl flex items-center gap-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 px-5 py-4 rounded-2xl flex items-center gap-3 text-sm font-medium">
        <i class="fa-solid fa-circle-xmark text-rose-500"></i> {{ session('error') }}
    </div>
    @endif

    {{-- ── Header ── --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Plans & Billing</h1>
            <p class="text-slate-500 mt-2">Manage your subscription, billing history, and plan features.</p>
        </div>

        @if($subscription)
        <div class="bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800 p-4 rounded-2xl flex items-center gap-4 shrink-0">
            <div class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-200 dark:shadow-none">
                <i class="fa-solid fa-crown text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Current Plan</p>
                <h4 class="font-black text-slate-800 dark:text-white text-lg">{{ $subscription->plan->name ?? 'Custom' }}</h4>
            </div>
            <div class="ml-4 pl-4 border-l border-indigo-100 dark:border-indigo-800">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Status</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest
                    {{ $subscription->status === 'active' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400' }}">
                    {{ ucfirst($subscription->status) }}
                </span>
            </div>
            @if($subscription->current_period_end)
            <div class="ml-4 pl-4 border-l border-indigo-100 dark:border-indigo-800">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Renews</p>
                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ $subscription->current_period_end->format('d M Y') }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- ── Plans Grid ── --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($plans as $plan)
                @php
                    $isCurrent = $activePlanId == $plan->id;
                    $icons     = ['Basic' => 'fa-seedling', 'Professional' => 'fa-bolt', 'Enterprise' => 'fa-rocket'];
                    $colors    = ['Basic' => 'bg-slate-700', 'Professional' => 'bg-indigo-600', 'Enterprise' => 'bg-rose-500'];
                    $icon  = $icons[$plan->name]  ?? 'fa-star';
                    $color = $colors[$plan->name] ?? 'bg-slate-700';
                @endphp
                <div class="relative bg-white dark:bg-slate-800 rounded-3xl border
                    {{ $isCurrent ? 'border-indigo-600 ring-4 ring-indigo-50 dark:ring-indigo-900/20' : 'border-slate-100 dark:border-slate-700 shadow-sm' }}
                    overflow-hidden transition-all hover:shadow-xl group flex flex-col">

                    @if($isCurrent)
                    <div class="absolute top-0 right-0 bg-indigo-600 text-white text-[9px] font-black px-4 py-1.5 rounded-bl-2xl uppercase tracking-widest">
                        Active
                    </div>
                    @endif

                    <div class="p-7 flex-1">
                        <div class="w-12 h-12 rounded-2xl {{ $color }} flex items-center justify-center text-white mb-5 group-hover:scale-110 transition-transform shadow-lg">
                            <i class="fa-solid {{ $icon }}"></i>
                        </div>

                        <h3 class="text-xl font-black text-slate-800 dark:text-white mb-1">{{ $plan->name }}</h3>
                        <p class="text-xs text-slate-400 mb-4">{{ $plan->description }}</p>

                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl font-black text-slate-800 dark:text-white">${{ number_format($plan->price_monthly, 0) }}</span>
                            <span class="text-slate-400 text-sm">/month</span>
                        </div>

                        <ul class="space-y-2.5 mb-6">
                            <li class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-400">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                                <strong>{{ $plan->max_rooms }}</strong> Rooms
                            </li>
                            <li class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-400">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                                <strong>{{ $plan->max_branches }}</strong> Branches
                            </li>
                            @if($plan->features)
                                @foreach($plan->features as $feature)
                                <li class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-400">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                                    {{ $feature }}
                                </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    <div class="px-7 pb-7">
                        @if($isCurrent)
                        <button disabled class="w-full py-3.5 bg-slate-100 dark:bg-slate-700 text-slate-400 font-black rounded-2xl uppercase tracking-widest text-xs cursor-not-allowed">
                            Current Plan
                        </button>
                        @else
                        <button onclick="openPaymentModal({{ $plan->id }}, '{{ $plan->name }}', {{ $plan->price_monthly }})"
                            class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-lg shadow-indigo-100 dark:shadow-none uppercase tracking-widest text-xs transition-all active:scale-95">
                            {{ $isCurrent ? 'Current Plan' : ($plan->price_monthly > ($subscription?->plan?->price_monthly ?? 0) ? 'Upgrade' : 'Downgrade') }}
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            {{-- ── Billing History ── --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
                    <h4 class="font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-file-invoice-dollar text-indigo-400"></i> Billing History
                    </h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-900/50">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Plan</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Activated</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Period End</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                            @forelse($invoices as $inv)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-black text-slate-800 dark:text-white">{{ $inv->plan?->name ?? 'Plan #'.$inv->subscription_plan_id }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $inv->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $inv->current_period_end ? $inv->current_period_end->format('d M Y') : '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-lg uppercase tracking-wider
                                        {{ $inv->status === 'active'   ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400' : '' }}
                                        {{ $inv->status === 'canceled' ? 'bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400' : '' }}
                                        {{ $inv->status === 'inactive' ? 'bg-slate-100 dark:bg-slate-700 text-slate-400' : '' }}
                                        {{ $inv->status === 'trialing' ? 'bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400' : '' }}
                                    ">{{ ucfirst($inv->status) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                                    <i class="fa-solid fa-file-invoice text-slate-200 dark:text-slate-700 text-4xl block mb-3"></i>
                                    No billing history available yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── Sidebar ── --}}
        <div class="space-y-6">
            {{-- Subscription Info --}}
            @if($subscription)
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-7 shadow-sm space-y-4">
                <h4 class="font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-indigo-400"></i> Subscription Details
                </h4>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Plan</span>
                        <span class="font-black text-slate-800 dark:text-white">{{ $subscription->plan?->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Price</span>
                        <span class="font-black text-slate-800 dark:text-white">${{ number_format($subscription->plan?->price_monthly ?? 0, 2) }}/mo</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Status</span>
                        <span class="font-black {{ $subscription->status === 'active' ? 'text-emerald-600' : 'text-amber-600' }}">{{ ucfirst($subscription->status) }}</span>
                    </div>
                    @if($subscription->current_period_end)
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Next Renewal</span>
                        <span class="font-black text-slate-800 dark:text-white">{{ $subscription->current_period_end->format('d M Y') }}</span>
                    </div>
                    @endif
                    @if($subscription->cancel_at_period_end)
                    <div class="mt-2 bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800 rounded-xl px-4 py-3 text-xs text-amber-700 dark:text-amber-400 font-medium">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                        Subscription will cancel at period end.
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Payment Details --}}
            <div class="bg-slate-900 rounded-3xl p-7 text-white relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl"></div>
                <h4 class="font-black mb-5 flex items-center gap-2 relative z-10">
                    <i class="fa-solid fa-credit-card text-indigo-400"></i>
                    Payment Details
                </h4>

                @if($subscription && $subscription->stripe_customer_id)
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 mb-5 relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center">
                            <i class="fa-brands fa-cc-visa text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold">Visa Ending in 4242</p>
                            <p class="text-[10px] text-slate-400">Expires 12/28</p>
                        </div>
                    </div>
                </div>
                @else
                <p class="text-sm text-slate-400 mb-5 leading-relaxed relative z-10">No payment method on file. Activate a plan to add billing info.</p>
                @endif

                <button class="w-full py-3 bg-white text-slate-900 font-black rounded-xl text-xs uppercase tracking-widest hover:bg-slate-100 transition relative z-10">
                    Update Card
                </button>
            </div>

            {{-- Cancel Subscription --}}
            @if($subscription && $subscription->status === 'active' && !$subscription->cancel_at_period_end)
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-rose-100 dark:border-rose-900/30 p-7">
                <h4 class="font-black text-slate-800 dark:text-white mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i> Danger Zone
                </h4>
                <p class="text-sm text-slate-500 mb-5 leading-relaxed">Want to stop your subscription? You'll keep access until <strong>{{ $subscription->current_period_end?->format('d M Y') ?? 'period end' }}</strong>.</p>
                <form action="{{ route('admin.billing.cancel') }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to cancel your subscription?')">
                    @csrf
                    <button type="submit" class="w-full py-3 border border-rose-200 dark:border-rose-800 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20 font-bold rounded-xl text-xs uppercase tracking-widest transition">
                        Cancel Subscription
                    </button>
                </form>
            </div>
            @endif

            {{-- Help --}}
            <div class="bg-indigo-600 rounded-3xl p-7 text-white">
                <h4 class="font-black mb-3">Need Help?</h4>
                <p class="text-sm text-indigo-100 mb-5 leading-relaxed">Have questions about our pricing or enterprise features? Our support team is here 24/7.</p>
                <a href="{{ route('admin.help-center.index') }}" class="inline-block px-5 py-3 bg-white/10 hover:bg-white/20 rounded-xl font-bold text-xs uppercase tracking-widest transition">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ── Upgrade Modal ── --}}
<div id="payment-modal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-800 rounded-[40px] w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="p-10">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">Confirm Upgrade</h2>
                    <p class="text-slate-500 mt-2">Switching to <span id="modal_plan_name" class="font-bold text-indigo-600">—</span> Plan</p>
                </div>
                <button onclick="closePaymentModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="bg-slate-50 dark:bg-slate-900/50 p-6 rounded-3xl mb-8 flex justify-between items-center">
                <span class="font-bold text-slate-600 dark:text-slate-400">Monthly Total</span>
                <span class="text-2xl font-black text-slate-800 dark:text-white" id="modal_plan_price">$0</span>
            </div>

            <form action="{{ route('admin.billing.subscribe') }}" method="POST">
                @csrf
                <input type="hidden" name="plan_id" id="modal_plan_id">

                <div class="space-y-4 mb-8">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Card Holder</span>
                        <input type="text" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl px-5 py-4 text-sm font-bold focus:ring-2 ring-indigo-500 outline-none dark:text-white" placeholder="Name on card">
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Card Details</span>
                        <div class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl px-5 py-4 text-sm font-bold text-slate-400">
                            ••••  ••••  ••••  4242 <span class="text-xs text-slate-300">(Test Mode)</span>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="payment_method" value="pm_card_visa">

                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-3xl shadow-xl shadow-indigo-200 dark:shadow-none uppercase tracking-widest transition-all active:scale-95">
                    Confirm & Activate
                </button>
                <p class="text-[10px] text-center text-slate-400 mt-5 leading-relaxed">By confirming, you agree to our terms. This environment runs in test/demo mode.</p>
            </form>
        </div>
    </div>
</div>

<script>
function openPaymentModal(planId, planName, planPrice) {
    document.getElementById('modal_plan_id').value   = planId;
    document.getElementById('modal_plan_name').innerText  = planName;
    document.getElementById('modal_plan_price').innerText = '$' + Number(planPrice).toFixed(2);
    document.getElementById('payment-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closePaymentModal() {
    document.getElementById('payment-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
window.addEventListener('click', function(e) {
    const modal = document.getElementById('payment-modal');
    if (e.target === modal) closePaymentModal();
});
</script>
@endsection
