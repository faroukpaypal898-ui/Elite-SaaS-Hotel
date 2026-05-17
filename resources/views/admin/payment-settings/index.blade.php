@extends('layouts.admin')

@section('title', __('payments.payment_gateways'))
@section('page_title', __('payments.payment_integration'))

@section('content')
@php
    $stripe = $gateways->where('name', 'stripe')->first();
    $stripeConfigured = $stripe && $stripe->is_active && 
                        !empty($stripe->credentials['secret_key'] ?? '') && 
                        !empty($stripe->credentials['public_key'] ?? '');
@endphp

<div class="mb-6">
    <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-lg dark:bg-indigo-900/30 dark:border-indigo-400">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-indigo-500 dark:text-indigo-400 mt-1"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-indigo-800 dark:text-indigo-200">{{ __('payments.routing_logic') }}</h3>
                <div class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
                    <p>{!! __('payments.routing_desc') !!}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($gateways as $gateway)
    @php
        $isCardNet = in_array($gateway->name, ['visa', 'mastercard', 'amex']);
        $isDisabled = $isCardNet && !$stripeConfigured;
    @endphp
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden flex flex-col transition hover:shadow-md {{ $isDisabled ? 'opacity-75 grayscale-[0.5]' : '' }}">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-white shadow-sm border border-slate-200 flex items-center justify-center text-xl text-slate-700">
                    @if($gateway->name == 'stripe') <i class="fab fa-stripe text-indigo-600"></i>
                    @elseif($gateway->name == 'paypal') <i class="fab fa-paypal text-blue-600"></i>
                    @elseif($gateway->name == 'square') <i class="fas fa-square text-gray-800"></i>
                    @elseif($gateway->name == 'visa') <i class="fab fa-cc-visa text-blue-800"></i>
                    @elseif($gateway->name == 'mastercard') <i class="fab fa-cc-mastercard text-red-600"></i>
                    @elseif($gateway->name == 'amex') <i class="fab fa-cc-amex text-blue-500"></i>
                    @else <i class="fas fa-credit-card text-slate-500"></i>
                    @endif
                </div>
                <h3 class="font-bold text-slate-800 dark:text-white text-lg">{{ $gateway->display_name }}</h3>
            </div>
            
            <form action="{{ route('admin.payment-gateways.update', $gateway) }}" method="POST" id="toggle-form-{{ $gateway->id }}">
                @csrf
                @method('PUT')
                <label class="relative inline-flex items-center {{ $isDisabled ? 'cursor-not-allowed pointer-events-none opacity-50' : 'cursor-pointer' }}">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" onchange="document.getElementById('toggle-form-{{ $gateway->id }}').submit();" {{ $gateway->is_active && !$isDisabled ? 'checked' : '' }} {{ $isDisabled ? 'disabled' : '' }}>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-emerald-500"></div>
                </label>
            </form>
        </div>
        
        <div class="p-6 flex-1 bg-white dark:bg-slate-800">
            @if($isCardNet)
                <div class="h-full flex flex-col justify-center items-center text-center p-4">
                    <i class="fas fa-shield-alt text-4xl {{ $isDisabled ? 'text-red-200 dark:text-red-900/30' : 'text-slate-200 dark:text-slate-600' }} mb-4"></i>
                    @if($isDisabled)
                        <p class="text-xs font-bold text-red-500 dark:text-red-400 mb-2 uppercase tracking-tighter">{{ __('payments.requires_stripe') }}</p>
                    @endif
                    <p class="text-sm text-slate-500 dark:text-slate-400">{!! __('payments.routing_notice', ['gateway' => $gateway->display_name]) !!}</p>
                </div>
            @else
                <form action="{{ route('admin.payment-gateways.update', $gateway) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <!-- We keep the checkbox state synced when submitting the form -->
                    <input type="hidden" name="is_active" value="1" @if(!$gateway->is_active) disabled @endif>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">{{ __('payments.environment') }}</label>
                        <select name="environment" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="sandbox" {{ $gateway->environment == 'sandbox' ? 'selected' : '' }}>{{ __('payments.sandbox') }}</option>
                            <option value="production" {{ $gateway->environment == 'production' ? 'selected' : '' }}>{{ __('payments.production') }}</option>
                        </select>
                    </div>

                    @php
                        // Getting dummy formatting based on the gateway name
                        $fields = [];
                        if ($gateway->name == 'stripe') $fields = ['public_key' => __('payments.public_key'), 'secret_key' => __('payments.secret_key'), 'webhook_secret' => __('payments.webhook_secret')];
                        elseif ($gateway->name == 'paypal') $fields = ['client_id' => __('payments.client_id'), 'client_secret' => __('payments.client_secret'), 'webhook_id' => __('payments.webhook_id')];
                        elseif ($gateway->name == 'adyen') $fields = ['merchant_account' => __('payments.merchant_account'), 'api_key' => __('payments.api_key'), 'client_key' => __('payments.client_key')];
                        elseif ($gateway->name == 'square') $fields = ['application_id' => __('payments.application_id'), 'access_token' => __('payments.access_token'), 'location_id' => __('payments.location_id')];
                        elseif ($gateway->name == 'authorize_net') $fields = ['api_login_id' => __('payments.api_login_id'), 'transaction_key' => __('payments.transaction_key')];
                        
                        $existingKeys = $gateway->credentials ?? [];
                    @endphp

                    @foreach($fields as $key => $label)
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">{{ $label }}</label>
                            <input type="password" name="credentials[{{ $key }}]" placeholder="{{ isset($existingKeys[$key]) && !empty($existingKeys[$key]) ? '••••••••••••••••' : __('payments.enter_value', ['label' => $label]) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none placeholder-slate-400">
                        </div>
                    @endforeach

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition text-sm">
                            {{ __('payments.save_config') }}
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
    @endforeach
</div>

@endsection
