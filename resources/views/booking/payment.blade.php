@extends('layouts.frontend')

@section('title', __('frontend.elite_payment_terminal') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/banner/10.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle">{{ __('frontend.secure_processing') }}</div>
                <div class="title">{{ __('frontend.elite_payment_terminal') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Payment Section -->
<section class="section-padding bg-darkblack">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="luxury-payment-container glass-card p-60">
                    @if(session('error'))
                        <div class="alert alert-danger bg-transparent border-danger text-danger mb-30 p-20 rounded-20 d-flex align-items-center glass-card" style="border-width: 1px !important; box-shadow: 0 10px 30px rgba(220, 53, 69, 0.2);">
                            <i class="fa fa-exclamation-triangle mr-15 fs-4"></i>
                            <div>
                                <h6 class="text-danger mb-0 font-weight-bold" style="letter-spacing: 1px;">{{ __('frontend.configuration_alert') }}</h6>
                                <p class="mb-0 extra-small opacity-80">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Order Summary Side -->
                        <div class="col-lg-4 mb-40 mb-lg-0">
                            <div class="order-summary-box glass-card rounded-30 border border-light-soft">
                                <h4 class="white mb-30 pb-10 border-bottom border-light-soft" style="font-family: 'Gilda Display', serif;">{{ __('frontend.booking_summary') }}</h4>
                                <div class="summary-item mb-20 pb-20 border-bottom border-light-soft">
                                    <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-5 d-block">{{ __('frontend.booking_id') ?? 'BOOKING ID' }}</label>
                                    <span class="white font-weight-bold">#{{ $booking->booking_number }}</span>
                                </div>
                                <div class="summary-item mb-20 pb-20 border-bottom border-light-soft">
                                    <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-5 d-block">{{ __('frontend.stay_period') }}</label>
                                    <span class="white text-sm opacity-80">{{ $booking->check_in }} - {{ $booking->check_out }}</span>
                                </div>
                                <div class="total-box pt-10">
                                    <h5 class="white mb-10 opacity-70">{{ __('frontend.payable_amount') }}</h5>
                                    <h3 class="text-gold" style="font-family: 'Gilda Display', serif;">${{ number_format($booking->total_amount, 2) }}</h3>
                                </div>
                                <div class="mt-40 pt-20 border-top border-light-soft">
                                    <p class="extra-small text-muted mb-0"><i class="fa fa-shield-check text-gold mr-2"></i> {{ __('frontend.elite_encrypted_transaction') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Methods Side -->
                        <div class="col-lg-8 ps-lg-5 text-start">
                            <h4 class="white mb-30" style="font-family: 'Gilda Display', serif;">{{ __('frontend.secure_checkout') }}</h4>
                            
                            <div class="payment-methods-grid row">
                                @foreach($gateways as $gateway)
                                <div class="col-md-6 mb-20">
                                    <div class="payment-card-wrapper h-100">
                                        <input type="radio" name="payment_method" id="gw_{{ $gateway->id }}" class="gw-radio-hidden" value="{{ $gateway->name }}">
                                        <label for="gw_{{ $gateway->id }}" class="luxury-gw-card h-100 mb-0">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <div class="gw-icon-box mr-15">
                                                        @if($gateway->name == 'paypal') <i class="fab fa-paypal"></i>
                                                        @elseif($gateway->name == 'stripe') <i class="fab fa-stripe"></i>
                                                        @else <i class="fa fa-credit-card"></i>
                                                        @endif
                                                    </div>
                                                    <div class="text-start">
                                                        <h6 class="white mb-2" style="font-size: 13px;">{{ $gateway->display_name }}</h6>
                                                        <p class="extra-small text-muted mb-0 opacity-50" style="font-size: 10px;">{{ __('frontend.secure_gateway') }}</p>
                                                    </div>
                                                </div>
                                                <div class="gw-selection-bubble"></div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-40">
                                <button id="btn-payment-execute" class="button-3 w-100 py-4 shadow-lg text-center d-flex align-items-center justify-content-center" disabled style="font-size: 16px; letter-spacing: 1px;">
                                    <span>{{ __('frontend.select_payment_method') }}</span>
                                </button>
                                <div class="payment-trust-icons d-flex justify-content-center gap-4" style="margin-top: 15px;">
                                    <i class="fab fa-cc-visa text-white fs-4 opacity-80 luxury-hover-icon"></i>
                                    <i class="fab fa-cc-mastercard text-white fs-4 opacity-80 luxury-hover-icon"></i>
                                    <i class="fab fa-cc-amex text-white fs-4 opacity-80 luxury-hover-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Elite Processing Overlay -->
<div id="payment-processing-overlay" class="elite-overlay">
    <div class="overlay-content text-center">
        <div class="processing-stage" id="stage-loader">
            <div class="royal-spinner mb-40">
                <div class="crown-icon-wrapper">
                    <i class="fa-solid fa-crown text-gold"></i>
                </div>
                <div class="spinner-border text-gold" role="status" style="width: 120px; height: 120px; border-width: 3px;"></div>
            </div>
        </div>
        
        <div class="success-stage d-none" id="stage-success">
            <div class="success-checkmark mb-40">
                <div class="check-icon">
                    <span class="icon-line line-tip"></span>
                    <span class="icon-line line-long"></span>
                    <div class="icon-circle"></div>
                    <div class="icon-fix"></div>
                </div>
            </div>
        </div>

        <h3 id="processing-title" class="white mb-15" style="font-family: 'Gilda Display', serif;">{{ __('frontend.securing_connection') }}</h3>
        <p id="processing-subtitle" class="text-gold extra-small mb-0 opacity-80" style="letter-spacing: 2px;">{{ __('frontend.elite_crypto_gateway_active') }}</p>
    </div>
</div>

<style>
    .luxury-payment-container {
        padding: 80px 60px !important;
        margin-top: -100px;
        position: relative;
        z-index: 10;
    }

    .alert.glass-card {
        margin-top: -20px;
        margin-bottom: 50px;
        padding: 30px 40px !important;
    }

    .order-summary-box {
        padding: 50px !important;
    }

    .summary-item {
        padding-bottom: 25px !important;
        margin-bottom: 25px !important;
    }

    .luxury-gw-card {
        padding: 10px !important;
        display: block;
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 22px;
        cursor: pointer;
        transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1);
        overflow: hidden;
    }

    .luxury-gw-card > div {
        padding: 25px 35px !important;
    }

    .ps-lg-5 {
        padding-left: 60px !important;
    }

    .glass-card {
        background: rgba(15, 15, 15, 0.85);
        backdrop-filter: blur(35px);
        -webkit-backdrop-filter: blur(35px);
        border: 1px solid rgba(189, 148, 90, 0.05);
        border-radius: 50px;
        box-shadow: 0 60px 150px rgba(0,0,0,0.9);
    }
    
    .bg-darkblack { background: #030303; }
    .bg-dark-soft { background: rgba(0,0,0,0.4); }
    .border-light-soft { border-color: rgba(189, 148, 90, 0.04) !important; }
    .rounded-30 { border-radius: 30px; }
    
    /* ABSOLUTE FORCE HIDE RADIOS */
    .gw-radio-hidden { 
        all: unset !important;
        position: absolute !important;
        opacity: 0 !important;
        visibility: hidden !important;
        width: 0 !important;
        height: 0 !important;
        pointer-events: none !important;
    }
    
    .luxury-gw-card:hover {
        background: rgba(189, 148, 90, 0.04);
        border-color: rgba(189, 148, 90, 0.3);
        transform: scale(1.01);
    }
    
    .gw-radio-hidden:checked + .luxury-gw-card {
        background: rgba(189, 148, 90, 0.08);
        border-color: #BD945A;
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    }
    
    .gw-icon-box {
        width: 50px;
        height: 50px;
        background: rgba(0,0,0,0.6);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #BD945A;
        transition: all 0.4s ease;
    }
    
    .gw-radio-hidden:checked + .luxury-gw-card .gw-icon-box {
        background: #BD945A;
        color: #fff;
        box-shadow: 0 10px 20px rgba(189, 148, 90, 0.3);
    }
    
    .gw-selection-bubble {
        width: 10px;
        height: 10px;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50%;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .gw-radio-hidden:checked + .luxury-gw-card .gw-selection-bubble {
        border-color: #BD945A;
        background: #BD945A;
        box-shadow: 0 0 10px rgba(189, 148, 90, 0.5);
    }
    
    .gw-radio-hidden:checked + .luxury-gw-card .gw-selection-bubble::after {
        display: none;
    }

    .elite-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.95);
        backdrop-filter: blur(20px);
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    .elite-overlay.active {
        display: flex;
        opacity: 1;
    }

    .royal-spinner {
        position: relative;
        display: inline-block;
    }

    .crown-icon-wrapper {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 35px;
        animation: crownFloat 2s infinite ease-in-out;
    }

    @keyframes crownFloat {
        0%, 100% { transform: translate(-50%, -55%); opacity: 0.8; }
        50% { transform: translate(-50%, -45%); opacity: 1; }
    }

    .success-checkmark {
        width: 100px;
        height: 100px;
        margin: 0 auto;
    }
    .check-icon {
        width: 80px;
        height: 80px;
        position: relative;
        border-radius: 50%;
        box-sizing: content-box;
        border: 4px solid #BD945A;
    }
    .check-icon .icon-line {
        height: 5px;
        background-color: #BD945A;
        display: block;
        border-radius: 2px;
        position: absolute;
        z-index: 10;
    }
    .check-icon .icon-line.line-tip {
        top: 46px;
        left: 14px;
        width: 25px;
        transform: rotate(45deg);
        animation: icon-line-tip 0.75s;
    }
    .check-icon .icon-line.line-long {
        top: 38px;
        right: 8px;
        width: 47px;
        transform: rotate(-45deg);
        animation: icon-line-long 0.75s;
    }
    @keyframes icon-line-tip {
        0% { width: 0; left: 1px; top: 19px; }
        54% { width: 0; left: 1px; top: 19px; }
        70% { width: 50px; left: -8px; top: 37px; }
        84% { width: 17px; left: 21px; top: 48px; }
        100% { width: 25px; left: 14px; top: 46px; }
    }
    @keyframes icon-line-long {
        0% { width: 0; right: 46px; top: 54px; }
        65% { width: 0; right: 46px; top: 54px; }
        84% { width: 55px; right: 0px; top: 35px; }
        100% { width: 47px; right: 8px; top: 38px; }
    }

    #btn-payment-execute:disabled {
        opacity: 0.3;
        cursor: not-allowed;
        background: #222 !important;
        border-color: #444 !important;
    }

    .luxury-hover-icon {
        transition: all 0.3s ease;
        cursor: help;
    }

    .luxury-hover-icon:hover {
        color: #BD945A !important;
        opacity: 1 !important;
        transform: translateY(-5px);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('.gw-radio-hidden');
        const payBtn = document.getElementById('btn-payment-execute');
        const overlay = document.getElementById('payment-processing-overlay');
        const procTitle = document.getElementById('processing-title');
        const stageLoader = document.getElementById('stage-loader');
        const stageSuccess = document.getElementById('stage-success');
        
        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                const name = this.nextElementSibling.querySelector('h6').innerText;
                payBtn.disabled = false;
                payBtn.innerHTML = `{{ __('frontend.complete_payment_with') }} ${name} <i class="fa fa-arrow-right ms-2 mt-1"></i>`;
                
                if(this.value === 'paypal') {
                    payBtn.style.background = '#0070ba';
                    payBtn.style.borderColor = '#0070ba';
                } else if(this.value === 'stripe') {
                    payBtn.style.background = '#635bff';
                    payBtn.style.borderColor = '#635bff';
                } else {
                    payBtn.style.background = '#BD945A';
                    payBtn.style.borderColor = '#BD945A';
                }
            });
        });

        payBtn.addEventListener('click', function() {
            const selectedGw = document.querySelector('.gw-radio-hidden:checked').value;
            
            // Show Elite Overlay
            overlay.classList.add('active');
            
            // Cycle Status Messages
            const messages = [
                "{{ __('frontend.establishing_link') }}",
                "{{ __('frontend.authorizing_funds') }}",
                "{{ __('frontend.finalizing_transaction') }}",
                "{{ __('frontend.redirecting_gateway') }}"
            ];
            
            let mIndex = 0;
            const interval = setInterval(() => {
                mIndex++;
                if (mIndex < messages.length) {
                    procTitle.innerText = messages[mIndex];
                    if (mIndex === messages.length - 1) {
                        // Switch to success stage
                        stageLoader.classList.add('d-none');
                        stageSuccess.classList.remove('d-none');
                        procTitle.classList.add('text-gold');
                    }
                } else {
                    clearInterval(interval);
                    
                    // Create and submit a dynamic form for CSRF protection and gateway data
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = "{{ route('booking.payment.initiate', $booking->id) }}";
                    
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = "{{ csrf_token() }}";
                    form.appendChild(csrfInput);
                    
                    const gatewayInput = document.createElement('input');
                    gatewayInput.type = 'hidden';
                    gatewayInput.name = 'gateway';
                    gatewayInput.value = selectedGw;
                    form.appendChild(gatewayInput);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            }, 1000);
        });
    });
</script>
@endsection