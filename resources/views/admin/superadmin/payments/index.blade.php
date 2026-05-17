@extends('layouts.superadmin')

@section('title', 'Platform Subscription Settings')
@section('page_title', 'Subscription Payment Gateways')

@section('content')
<div class="mb-6">
    <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-lg dark:bg-indigo-900/30 dark:border-indigo-400">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-shield-alt text-indigo-500 dark:text-indigo-400 mt-1"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-indigo-800 dark:text-indigo-200">Platform-Wide Configuration</h3>
                <div class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
                    <p>Configure the payment gateways that will be used for <strong>SaaS Subscriptions</strong>. These settings are global and not tied to any specific hotel.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    @foreach(['stripe', 'paypal'] as $gatewayName)
    @php
        $gateway = $gateways->where('name', $gatewayName)->first();
        if (!$gateway) {
            // Create dummy if doesn't exist just for UI (though it should be seeded)
            continue;
        }
    @endphp
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-slate-700 overflow-hidden flex flex-col transition-all hover:shadow-2xl">
        <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center text-3xl">
                    @if($gateway->name == 'stripe') <i class="fab fa-stripe text-[#635BFF]"></i>
                    @else <i class="fab fa-paypal text-[#003087]"></i>
                    @endif
                </div>
                <div>
                    <h3 class="font-black text-slate-800 dark:text-white text-xl uppercase tracking-tight">{{ $gateway->display_name }}</h3>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Platform Gateway</p>
                </div>
            </div>
            
            <form action="{{ route('superadmin.payment-settings.update', $gateway->id) }}" method="POST" id="toggle-form-{{ $gateway->id }}">
                @csrf
                @method('PUT')
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" onchange="document.getElementById('toggle-form-{{ $gateway->id }}').submit();" {{ $gateway->is_active ? 'checked' : '' }}>
                    <div class="w-14 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all dark:border-slate-600 peer-checked:bg-emerald-500"></div>
                </label>
            </form>
        </div>
        
        <div class="p-8 flex-1 bg-white dark:bg-slate-800">
            <form action="{{ route('superadmin.payment-settings.update', $gateway->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <input type="hidden" name="is_active" value="1" @if(!$gateway->is_active) disabled @endif>

                <div class="space-y-2">
                    <label class="block text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest ml-1">Environment</label>
                    <select name="environment" class="w-full bg-slate-50 dark:bg-slate-900 border-none text-slate-800 dark:text-white rounded-2xl p-4 text-sm focus:ring-2 focus:ring-primary outline-none transition-all">
                        <option value="sandbox" {{ $gateway->environment == 'sandbox' ? 'selected' : '' }}>Sandbox (Development & Testing)</option>
                        <option value="production" {{ $gateway->environment == 'production' ? 'selected' : '' }}>Production (Live Payments)</option>
                    </select>
                </div>

                @php
                    $fields = [];
                    if ($gateway->name == 'stripe') $fields = ['public_key' => 'Publishable Key', 'secret_key' => 'Secret Key', 'webhook_secret' => 'Webhook Secret'];
                    elseif ($gateway->name == 'paypal') $fields = ['client_id' => 'Client ID', 'client_secret' => 'Client Secret'];
                    
                    $existingKeys = $gateway->credentials ?? [];
                @endphp

                @foreach($fields as $key => $label)
                    <div class="space-y-2">
                        <label class="block text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest ml-1">{{ $label }}</label>
                        <input type="password" name="credentials[{{ $key }}]" 
                            placeholder="{{ isset($existingKeys[$key]) && !empty($existingKeys[$key]) ? '••••••••••••••••' : 'Enter ' . $label }}" 
                            class="w-full bg-slate-50 dark:bg-slate-900 border-none text-slate-800 dark:text-white rounded-2xl p-4 text-sm focus:ring-2 focus:ring-primary outline-none placeholder-slate-400 transition-all font-mono">
                    </div>
                @endforeach

                <div class="pt-4">
                    <button type="submit" class="w-full bg-slate-900 dark:bg-primary hover:bg-black dark:hover:bg-primary-hover text-white font-black py-4 px-6 rounded-2xl transition-all shadow-lg hover:scale-[1.02] active:scale-[0.98]">
                        Update {{ $gateway->display_name }} Configuration
                    </button>
                    <p class="text-[10px] text-center text-slate-400 mt-4 uppercase tracking-tighter">Changes take effect immediately across all platform subscriptions.</p>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
