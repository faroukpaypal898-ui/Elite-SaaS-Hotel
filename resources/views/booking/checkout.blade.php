@extends('layouts.frontend')

@section('title', __('frontend.finalize_your_stay') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Checkout Loading Overlay -->
<div id="checkout-overlay" class="luxury-overlay d-none">
    <div class="overlay-content">
        <div class="luxury-spinner"></div>
        <h4 class="font-gilda text-gold mt-30 mb-10">{{ __('frontend.securing_suite') }}</h4>
        <p class="extra-small uppercase tracking-widest white opacity-50">{{ __('frontend.please_wait_process') }}</p>
    </div>
</div>

<!-- Header Banner - Minimal for Checkout -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="6" data-background="{{ asset('assets/frontend/img/banner/10.jpg') }}" style="height: 40vh; min-height: 300px;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mt-60">
                <div class="subtitle uppercase tracking-widest text-gold mb-10">{{ __('frontend.reservation_process') }}</div>
                <h1 class="title font-gilda white">{{ __('frontend.finalize_your_stay') }}</h1>
            </div>
        </div>
    </div>
</section>

<!-- Advanced Checkout Experience -->
<section class="section-padding bg-darkblack overflow-hidden">
    <div class="container">
        <!-- Progress Stepper -->
        <div class="row justify-content-center mb-60">
            <div class="col-lg-8">
                <div class="checkout-stepper d-flex justify-content-between position-relative">
                    <div class="step-item active">
                        <div class="step-circle">1</div>
                        <span class="step-label">{{ __('frontend.selection') }}</span>
                    </div>
                    <div class="step-item active pulse">
                        <div class="step-circle">2</div>
                        <span class="step-label">{{ __('frontend.details') }}</span>
                    </div>
                    <div class="step-item">
                        <div class="step-circle">3</div>
                        <span class="step-label">{{ __('frontend.payment') }}</span>
                    </div>
                    <div class="stepper-line"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Guest & Stay Details -->
            <div class="col-lg-8">
                <form action="{{ route('booking.store') }}" method="POST" id="checkout-form">
                    @csrf
                    @foreach($variants as $v)
                    <input type="hidden" name="room_variant_ids[]" value="{{ $v->id }}">
                    @endforeach

                    <!-- Card 1: Stay Information -->
                    <div class="checkout-card mb-40 animate-up">
                        <div class="card-header-luxury">
                            <i class="fa-solid fa-calendar-days text-gold"></i>
                            <h4 class="font-gilda mb-0 ml-15">{{ __('frontend.stay_schedule') }}</h4>
                        </div>
                        <div class="card-body-luxury">
                            <div class="row">
                                <div class="col-md-6 mb-20">
                                    <div class="input-luxury-group">
                                        <label>{{ __('frontend.checkin_date') }}</label>
                                        <div class="input-with-icon">
                                            <i class="fa-regular fa-calendar-check"></i>
                                            <input type="date" name="check_in" id="check_in_input" class="form-control" required value="{{ old('check_in', $checkIn->format('Y-m-d')) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-20">
                                    <div class="input-luxury-group">
                                        <label>{{ __('frontend.checkout_date') }}</label>
                                        <div class="input-with-icon">
                                            <i class="fa-regular fa-calendar-xmark"></i>
                                            <input type="date" name="check_out" id="check_out_input" class="form-control" required value="{{ old('check_out', $checkOut->format('Y-m-d')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="stay-info-banner mt-20">
                                <i class="fa-solid fa-moon mr-10"></i>
                                <span id="stay-nights-display">{{ $nights }}</span> {{ __('frontend.stay_nights_luxury') }}
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Personal Information -->
                    <div class="checkout-card mb-40 animate-up" style="animation-delay: 0.1s;">
                        <div class="card-header-luxury">
                            <i class="fa-solid fa-user-crown text-gold"></i>
                            <h4 class="font-gilda mb-0 ml-15">{{ __('frontend.guest_information') }}</h4>
                        </div>
                        <div class="card-body-luxury">
                            <div class="d-flex align-items-center mb-30 p-35 bg-black-opacity-20 rounded-20">
                                <div class="guest-profile-circle flex-shrink-0" style="margin-left: 10px;">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <div class="ml-30 flex-grow-1">
                                    <p class="white font-weight-bold mb-0" style="font-size: 18px;">{{ auth()->user()->name }}</p>
                                    <p class="text-gold extra-small uppercase tracking-widest mb-0" style="opacity: 0.95;">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="flex-shrink-0 ml-20">
                                    <span class="badge-vip">{{ __('frontend.verified_guest') }}</span>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-luxury-group">
                                        <label>{{ __('frontend.whatsapp_phone') }}</label>
                                        <div class="input-with-icon">
                                            <i class="fa-brands fa-whatsapp"></i>
                                            <input type="text" name="whatsapp_phone" class="form-control" placeholder="+1..." value="{{ old('whatsapp_phone', auth()->user()->whatsapp_phone) }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-luxury-group">
                                        <label>{{ __('frontend.special_requests') }}</label>
                                        <div class="input-with-icon">
                                            <i class="fa-regular fa-comment-dots"></i>
                                            <input type="text" name="notes" class="form-control" placeholder="e.g. Birthday, Early Check-in">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Enhancements (Upsells) -->
                    @if(isset($upsells) && $upsells->count() > 0)
                    <div class="checkout-card mb-40 animate-up" style="animation-delay: 0.2s;">
                        <div class="card-header-luxury">
                            <i class="fa-solid fa-sparkles text-gold"></i>
                            <h4 class="font-gilda mb-0 ml-15">{{ __('frontend.enhance_experience') }}</h4>
                        </div>
                        <div class="card-body-luxury">
                            @foreach($upsells as $category => $items)
                            <div class="upsell-category-group mb-30">
                                <h6 class="text-gold uppercase tracking-widest mb-20" style="font-size: 11px; opacity: 0.8; border-bottom: 1px solid rgba(189, 148, 90, 0.2); padding-bottom: 8px;">
                                    {{ ucfirst($category) }}
                                </h6>
                                <div class="row">
                                    @foreach($items as $upsell)
                                    <div class="col-md-6 mb-20">
                                        <label class="upsell-luxury-card h-100">
                                            <input type="checkbox" class="upsell-toggle visually-hidden" data-price="{{ $upsell->price }}" data-pricing-type="{{ $upsell->pricing_type }}" name="upsells[{{ $upsell->id }}]" value="1">
                                            <div class="upsell-content">
                                                <div class="icon-box"><i class="fa-solid {{ $upsell->icon ?? 'fa-gift' }}"></i></div>
                                                <div class="details">
                                                    <h6 class="white mb-5">{{ $upsell->name }}</h6>
                                                    <p class="extra-small mb-10" style="opacity: 0.9;">{{ $upsell->description }}</p>
                                                    <span class="price">+${{ number_format($upsell->price, 2) }}{{ $upsell->pricing_type == 'per_night' ? '/nt' : ($upsell->pricing_type == 'per_person' ? '/pp' : '') }}</span>
                                                </div>
                                                <div class="check-mark"><i class="fa-solid fa-check"></i></div>
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Card 4: Promo Code -->
                    <div class="checkout-card mb-40 animate-up" style="animation-delay: 0.3s;">
                        <div class="card-header-luxury">
                            <i class="fa-solid fa-ticket text-gold"></i>
                            <h4 class="font-gilda mb-0 ml-15">{{ __('frontend.promo_code_label') }}</h4>
                        </div>
                        <div class="card-body-luxury">
                            <div class="promo-input-wrapper">
                                <input type="text" id="coupon_code_input" name="coupon_code" class="form-control luxury-input-standard" placeholder="{{ __('frontend.enter_valid_code') }}">
                                <button type="button" id="apply_coupon_btn" class="btn-apply-promo">{{ __('frontend.apply_coupon') }}</button>
                            </div>
                            <div id="coupon-message" class="extra-small mt-15 d-none font-weight-bold"></div>
                        </div>
                    </div>

                    <!-- Card 5: Loyalty Points Redemption -->
                    @if(auth()->user() && $loyaltyPoints > 0)
                    <div class="checkout-card mb-40 animate-up" style="animation-delay: 0.35s;">
                        <div class="card-header-luxury">
                            <i class="fa-solid fa-gem text-gold"></i>
                            <h4 class="font-gilda mb-0 ml-15">Loyalty Rewards</h4>
                        </div>
                        <div class="card-body-luxury">
                            <div class="d-flex justify-content-between align-items-center mb-20">
                                <div>
                                    <p class="white mb-0" style="font-weight: 700;">Redeem Your Points</p>
                                    <p class="extra-small text-gold uppercase tracking-widest mb-0" style="opacity: 0.8;">100 Points = $1.00 Discount</p>
                                </div>
                                <div class="text-right">
                                    <p class="extra-small mb-0" style="color: #888;">Available Balance</p>
                                    <p class="white font-weight-bold mb-0">{{ number_format($loyaltyPoints) }} pts</p>
                                </div>
                            </div>
                            <div class="promo-input-wrapper">
                                <input type="number" id="redeem_points_input" name="redeem_points" class="form-control luxury-input-standard" placeholder="Enter points to redeem" min="0" max="{{ $maxRedeemable }}" step="100">
                                <button type="button" id="apply_points_btn" class="btn-apply-promo">Redeem</button>
                            </div>
                            <div id="points-message" class="extra-small mt-15 d-none font-weight-bold"></div>
                        </div>
                    </div>
                    @endif

                    <!-- Terms & Agreement -->
                    <div class="agreement-box mb-40 animate-up" style="animation-delay: 0.4s;">
                        <label class="custom-checkbox">
                            <input type="checkbox" required>
                            <span class="checkmark"></span>
                            <span class="label-text">{{ __('frontend.agree_terms') }} <a href="#" class="text-gold">{{ __('frontend.terms_of_service') }}</a> {{ __('common.and') ?? 'and' }} <a href="#" class="text-gold">{{ __('frontend.cancellation_policy') }}</a>.</span>
                        </label>
                    </div>

                    <button type="submit" class="button-luxury-submit w-100 mb-60 text-uppercase" id="submit-btn">
                        <span>{{ __('frontend.confirm_reservation') }}</span>
                        <div class="btn-shimmer"></div>
                    </button>
                </form>
            </div>

            <!-- Right Side: Order Summary (Sticky) -->
            <div class="col-lg-4">
                <div class="summary-wrapper sticky-top">
                    <div class="summary-card glass-card">
                        <div class="summary-header">
                            <h4 class="font-gilda white mb-0">{{ __('frontend.booking_summary') }}</h4>
                        </div>
                        
                        <div class="summary-room-info p-55">
                            @if($variants->count() == 1)
                            <div class="rounded-30 overflow-hidden mb-30 position-relative">
                                <img src="{{ $variant->room->main_image ? asset('storage/'.$variant->room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="img-fluid" alt="">
                                <div class="price-badge-floating">${{ number_format($variant->price, 2) }} <small>/nt</small></div>
                            </div>
                            <h6 class="text-gold mb-15 uppercase tracking-widest" style="font-size: 11px;">{{ $variant->name }} {{ __('frontend.room') ?? 'Room' }}</h6>
                            <h5 class="white font-gilda" style="font-size: 26px; line-height: 1.4;">{{ $variant->room->name }}</h5>
                            @else
                            <h5 class="white font-gilda mb-20" style="font-size: 22px;">{{ $variants->count() }} {{ __('frontend.rooms_selected') ?? 'Rooms Selected' }}</h5>
                            <div class="selected-rooms-list">
                                @foreach($variants as $v)
                                <div class="d-flex align-items-center mb-15 p-15" style="border: 1px solid rgba(255,255,255,0.08); border-radius: 15px; background: rgba(0,0,0,0.2);">
                                    <div class="flex-shrink-0" style="margin-right: 15px;">
                                        <img src="{{ $v->room->main_image ? asset('storage/'.$v->room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                    </div>
                                    <div>
                                        <h6 class="white mb-1 font-gilda" style="font-size: 16px;">{{ $v->room->name }}</h6>
                                        <span class="text-gold uppercase tracking-widest" style="font-size: 10px;">{{ $v->name }} • ${{ number_format($v->price, 2) }}/nt</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <div class="summary-ledger p-55 border-top border-light-soft">
                            <div class="ledger-row">
                                <span class="label">{{ __('frontend.base_amount') }}</span>
                                <span class="value" id="base-amount-display">${{ number_format($total, 2) }}</span>
                            </div>
                            
                            <div id="upsell-summary-rows">
                                <!-- Dynamic Upsells -->
                            </div>

                            <div id="coupon-row" class="ledger-row text-success" style="display: none;">
                                <span class="label">{{ __('frontend.promo_discount') }}</span>
                                <span class="value" id="coupon-discount-display">-$0.00</span>
                            </div>

                            <div class="ledger-total mt-35 pt-35">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="total-label">
                                        <h6 class="white mb-5 uppercase tracking-widest" style="font-size: 11px; opacity: 0.9;">{{ __('frontend.estimated_total') }}</h6>
                                        <p class="text-gold extra-small mb-0">{{ __('frontend.taxes_included') }}</p>
                                    </div>
                                    <h3 class="total-value text-gold mb-0 font-gilda" id="grand-total-display">${{ number_format($total, 2) }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="summary-footer p-45 bg-black-opacity-40 text-center">
                            <div class="loyalty-teaser">
                                <i class="fa-solid fa-gem text-gold mr-10" style="font-size: 20px;"></i>
                                <span class="extra-small white uppercase tracking-widest" style="opacity: 0.95; font-size: 12px;">{{ __('frontend.earn_points') }} <b class="text-gold" id="loyalty-points-preview" style="font-size: 16px;">{{ number_format($total) }}</b> {{ __('frontend.points') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="trust-badges mt-40 text-center animate-up" style="animation-delay: 0.5s;">
                    <div class="d-inline-flex align-items-center gap-20">
                        <div class="badge-item opacity-70"><i class="fa fa-shield-check text-gold"></i> {{ __('frontend.ssl_secure') }}</div>
                        <div class="badge-item opacity-70"><i class="fa fa-credit-card text-gold"></i> {{ __('frontend.trusted_pay') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    :root {
        --lux-gold: #BD945A;
        --lux-gold-light: #d4b07d;
        --lux-dark: #0A0A0A;
        --lux-card: #111111;
    }

    .bg-darkblack { background: var(--lux-dark); }
    .font-gilda { font-family: 'Gilda Display', serif; }
    .text-gold { color: var(--lux-gold); }
    
    /* Stepper */
    .checkout-stepper { max-width: 600px; margin: 0 auto; padding: 40px 0; }
    .step-item { z-index: 2; text-align: center; }
    .step-circle {
        width: 45px; height: 45px; background: #151515; border: 2px solid #444;
        color: #fff; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; font-weight: 800; margin: 0 auto 15px;
        transition: all 0.4s; font-size: 16px;
    }
    .step-item.active .step-circle { background: var(--lux-gold); color: #fff; border-color: var(--lux-gold); box-shadow: 0 0 30px rgba(189, 148, 90, 0.5); }
    .step-label { font-size: 12px; text-transform: uppercase; letter-spacing: 3px; color: #888; font-weight: 700; }
    .step-item.active .step-label { color: #fff; }
    .stepper-line {
        position: absolute; top: 62px; left: 0; width: 100%; height: 3px;
        background: #252525; z-index: 1;
    }
    .pulse .step-circle { animation: luxPulse 2s infinite; }
    @keyframes luxPulse { 0% { box-shadow: 0 0 0 0 rgba(189, 148, 90, 0.7); } 70% { box-shadow: 0 0 0 25px rgba(189, 148, 90, 0); } 100% { box-shadow: 0 0 0 0 rgba(189, 148, 90, 0); } }

    /* Cards */
    .checkout-card {
        background: var(--lux-card);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 35px;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
    }
    .card-header-luxury {
        padding: 35px 45px; border-bottom: 1px solid rgba(255,255,255,0.08);
        display: flex; align-items: center; background: rgba(255,255,255,0.03);
    }
    .card-header-luxury i { font-size: 24px; min-width: 30px; text-align: center; color: var(--lux-gold) !important; }
    .card-body-luxury { padding: 45px; }

    /* Inputs */
    .input-luxury-group label {
        display: block; font-size: 12px; text-transform: uppercase;
        letter-spacing: 3px; color: var(--lux-gold); font-weight: 800; margin-bottom: 20px;
        text-shadow: 0 3px 6px rgba(0,0,0,0.6);
    }
    .input-with-icon { position: relative; }
    .input-with-icon i { position: absolute; left: 25px; top: 50%; transform: translateY(-50%); color: var(--lux-gold); font-size: 18px; opacity: 0.8; }
    .input-luxury-group .form-control {
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15);
        border-radius: 18px; padding: 22px 25px 22px 65px; color: #fff; font-size: 16px;
        transition: all 0.4s; font-weight: 500;
    }
    .input-luxury-group .form-control:focus {
        border-color: var(--lux-gold); background: rgba(255,255,255,0.1); box-shadow: 0 0 25px rgba(189, 148, 90, 0.2); outline: none;
    }
    .input-luxury-group .form-control::placeholder { color: #555; }

    /* Upsells */
    .upsell-luxury-card { cursor: pointer; display: block; }
    .upsell-content {
        background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 25px; padding: 30px; display: flex; align-items: center;
        position: relative; transition: all 0.4s;
    }
    .upsell-toggle:checked + .upsell-content {
        background: rgba(189, 148, 90, 0.15); border-color: var(--lux-gold);
        transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    }
    .icon-box {
        width: 65px; height: 65px; background: rgba(255,255,255,0.06);
        border-radius: 20px; display: flex; align-items: center; justify-content: center;
        color: var(--lux-gold); font-size: 26px; margin-right: 25px;
    }
    .details h6 { font-size: 17px; margin-bottom: 8px; font-weight: 700; color: #fff; }
    .details p { line-height: 1.6; color: #888 !important; font-weight: 500; font-size: 12px; }
    .details .price { color: var(--lux-gold); font-weight: 900; font-size: 15px; letter-spacing: 1px; }
    .check-mark {
        position: absolute; right: 25px; top: 25px; width: 28px; height: 28px;
        background: #1a1a1a; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; color: #fff; font-size: 12px; transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .upsell-toggle:checked + .upsell-content .check-mark { background: var(--lux-gold); border-color: var(--lux-gold); }

    /* Promo */
    .promo-input-wrapper { display: flex; gap: 20px; align-items: stretch; }
    .btn-apply-promo {
        background: #151515; color: #fff; border: 1px solid #444; border-radius: 18px;
        padding: 0 45px; text-transform: uppercase; font-size: 13px; letter-spacing: 3px;
        font-weight: 900; transition: 0.3s; white-space: nowrap; min-width: fit-content;
    }
    .btn-apply-promo:hover { background: var(--lux-gold); border-color: var(--lux-gold); color: #fff; transform: translateY(-3px); }

    /* Submit Button */
    .button-luxury-submit {
        background: var(--lux-gold); border: none; border-radius: 25px;
        padding: 32px; color: #fff; font-size: 18px; font-weight: 900;
        letter-spacing: 6px; position: relative; overflow: hidden; transition: 0.4s;
        box-shadow: 0 20px 45px rgba(189, 148, 90, 0.3);
    }
    .button-luxury-submit:hover { background: var(--lux-gold-light); transform: translateY(-8px); box-shadow: 0 30px 60px rgba(189, 148, 90, 0.4); }
    .btn-shimmer {
        position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmer 2s infinite;
    }
    @keyframes shimmer { 0% { left: -100%; } 100% { left: 200%; } }

    /* Summary Card Styling */
    .summary-card { 
        padding: 0 !important; overflow: hidden; border-radius: 50px; border: 1px solid rgba(255,255,255,0.08); 
        box-shadow: 0 50px 100px rgba(0,0,0,0.6);
        background: linear-gradient(145deg, var(--lux-card), #080808);
    }
    .summary-header { padding: 55px 55px 40px; border-bottom: 1px solid rgba(255,255,255,0.06); background: rgba(255,255,255,0.01); }
    .summary-room-info { padding: 55px !important; }
    .summary-ledger { padding: 55px !important; background: rgba(0,0,0,0.2); }
    .ledger-row { display: flex; justify-content: space-between; margin-bottom: 25px; align-items: center; }
    .ledger-row .label { font-size: 14px; color: #777; text-transform: uppercase; letter-spacing: 2.5px; font-weight: 700; }
    .ledger-row .value { font-weight: 800; color: #fff; font-size: 18px; }
    
    .ledger-total { border-top: 1px dashed rgba(255,255,255,0.15); }
    .total-value { font-size: 30px; line-height: 1.2; text-shadow: 0 10px 20px rgba(0,0,0,0.4); white-space: nowrap; }
    
    .summary-footer { padding: 45px 55px; background: #050505; border-top: 1px solid rgba(255,255,255,0.05); }

    .trust-badges { 
        display: flex; justify-content: center; gap: 40px; margin: 50px 0;
        opacity: 0.7; font-size: 14px; color: #fff;
    }
    .trust-badges span { transition: 0.3s; cursor: default; }
    .trust-badges span:hover { opacity: 1; color: var(--lux-gold); transform: translateY(-3px); }
    .trust-badges i { color: var(--lux-gold); margin-right: 10px; }
    
    .sticky-top { top: 120px; z-index: 10; }

    .animate-up { animation: luxUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both; }
    @keyframes luxUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    
    .guest-profile-circle {
        width: 75px; height: 75px; background: var(--lux-gold); border-radius: 22px;
        display: flex; align-items: center; justify-content: center; color: #fff;
        font-size: 28px; font-family: 'Gilda Display'; font-weight: 900;
        box-shadow: 0 10px 20px rgba(189, 148, 90, 0.3);
    }
    .badge-vip {
        background: var(--lux-gold); border: none;
        color: #fff; padding: 6px 15px; border-radius: 8px;
        font-size: 11px; font-weight: 900; letter-spacing: 2px;
        box-shadow: 0 5px 15px rgba(189, 148, 90, 0.3);
    }
    
    .stay-info-banner {
        padding: 20px 30px; background: rgba(189, 148, 90, 0.1); border-left: 4px solid var(--lux-gold);
        color: #fff; font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;
    }

    /* Custom Checkbox */
    .custom-checkbox { display: flex; align-items: flex-start; cursor: pointer; padding: 15px 0; }
    .checkmark { 
        width: 30px; height: 30px; border: 2px solid #555; border-radius: 10px;
        margin-right: 22px; position: relative; transition: 0.3s; flex-shrink: 0; margin-top: 2px;
        background: rgba(255,255,255,0.04);
    }
    .custom-checkbox input:checked + .checkmark { background: var(--lux-gold); border-color: var(--lux-gold); }
    .custom-checkbox input:checked + .checkmark::after {
        content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff; font-size: 15px;
    }
    .label-text { color: #aaa; font-size: 15px; font-weight: 500; line-height: 1.8; }
    .label-text a { font-weight: 800; text-decoration: underline; transition: 0.3s; color: var(--lux-gold); }
    .label-text a:hover { color: #fff; }
    .visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0; }

    /* Overlay CSS */
    .luxury-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.98); z-index: 9999;
        display: flex; align-items: center; justify-content: center;
    }
    .overlay-content { text-align: center; }
    .luxury-spinner {
        width: 80px; height: 80px; border: 3px solid rgba(189, 148, 90, 0.1);
        border-top-color: var(--lux-gold); border-radius: 50%;
        animation: luxSpin 1s linear infinite; margin: 0 auto;
    }
    @keyframes luxSpin { to { transform: rotate(360deg); } }
    .d-none { display: none !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkoutForm = document.getElementById('checkout-form');
    const checkoutOverlay = document.getElementById('checkout-overlay');

    checkoutForm.addEventListener('submit', function() {
        checkoutOverlay.classList.remove('d-none');
    });

    const toggles = document.querySelectorAll('.upsell-toggle');
    const grandTotalDisplay = document.getElementById('grand-total-display');
    const loyaltyPreview = document.getElementById('loyalty-points-preview');
    const upsellSummaryContainer = document.getElementById('upsell-summary-rows');
    
    const applyCouponBtn = document.getElementById('apply_coupon_btn');
    const couponInput = document.getElementById('coupon_code_input');
    const couponMessage = document.getElementById('coupon-message');
    const couponRow = document.getElementById('coupon-row');
    const couponDiscountDisplay = document.getElementById('coupon-discount-display');

    const checkInInput = document.getElementById('check_in_input');
    const checkOutInput = document.getElementById('check_out_input');
    const nightsDisplay = document.getElementById('stay-nights-display');

    const applyPointsBtn = document.getElementById('apply_points_btn');
    const pointsInput = document.getElementById('redeem_points_input');
    const pointsMessage = document.getElementById('points-message');
    const pointsRow = document.createElement('div');
    pointsRow.className = 'ledger-row text-gold';
    pointsRow.style.display = 'none';
    pointsRow.id = 'points-discount-row';
    pointsRow.innerHTML = '<span class="label">Loyalty Discount</span><span class="value" id="points-discount-display">-$0.00</span>';
    couponRow.parentNode.insertBefore(pointsRow, couponRow.nextSibling);

    const baseTotal = {{ $total }};
    let currentNights = {{ $nights }};
    let currentCouponDiscount = 0;
    let currentPointsDiscount = 0;
    
    function updateStayInfo() {
        const start = new Date(checkInInput.value);
        const end = new Date(checkOutInput.value);
        if(start && end && end > start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            currentNights = diffDays;
            nightsDisplay.innerText = diffDays;
            calculateTotal();
        }
    }

    function calculateTotal() {
        let upsellTotal = 0;
        upsellSummaryContainer.innerHTML = '';

        toggles.forEach(toggle => {
            if (toggle.checked) {
                const name = toggle.closest('.upsell-luxury-card').querySelector('h6').innerText;
                let price = parseFloat(toggle.dataset.price);
                const pricingType = toggle.dataset.pricingType;

                if (pricingType === 'per_night') {
                    price = price * currentNights;
                } else if (pricingType === 'per_person') {
                    price = price * 1;
                }
                
                upsellTotal += price;

                const row = document.createElement('div');
                row.className = 'ledger-row';
                row.innerHTML = `<span class="label">${name}</span><span class="value">+$${price.toFixed(2)}</span>`;
                upsellSummaryContainer.appendChild(row);
            }
        });
        
        const finalTotal = (baseTotal + upsellTotal) - currentCouponDiscount - currentPointsDiscount;
        const finalTotalFormatted = '$' + finalTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        
        grandTotalDisplay.innerHTML = finalTotalFormatted;
        
        const loyaltyMultiplier = {{ $loyaltyMultiplier }};
        const earnedPoints = Math.floor(finalTotal * loyaltyMultiplier * 10); // 1 USD = 10 pts
        loyaltyPreview.innerHTML = earnedPoints.toLocaleString();
    }

    toggles.forEach(toggle => {
        toggle.addEventListener('change', calculateTotal);
    });

    checkInInput.addEventListener('change', updateStayInfo);
    checkOutInput.addEventListener('change', updateStayInfo);

    if (applyPointsBtn) {
        applyPointsBtn.addEventListener('click', function() {
            const points = parseInt(pointsInput.value);
            const maxPoints = {{ $maxRedeemable }};
            
            pointsMessage.classList.remove('d-none', 'text-success', 'text-danger');

            if (isNaN(points) || points < 0) {
                pointsMessage.innerHTML = 'Please enter a valid amount of points.';
                pointsMessage.classList.add('text-danger');
                return;
            }

            if (points > maxPoints) {
                pointsMessage.innerHTML = 'You can redeem up to ' + maxPoints.toLocaleString() + ' points.';
                pointsMessage.classList.add('text-danger');
                return;
            }

            currentPointsDiscount = points / 100;
            pointsMessage.innerHTML = '<i class="fa fa-circle-check mr-5"></i> Points applied!';
            pointsMessage.classList.add('text-success');
            
            pointsRow.style.display = 'flex';
            document.getElementById('points-discount-display').innerHTML = '-$' + currentPointsDiscount.toLocaleString('en-US', {minimumFractionDigits: 2});
            
            calculateTotal();
        });
    }

    applyCouponBtn.addEventListener('click', function() {
        const code = couponInput.value.trim();
        if (!code) return;

        applyCouponBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        applyCouponBtn.disabled = true;

        fetch('{{ route("booking.checkout.validate-coupon", ["subdomain" => request()->route("subdomain") ?? "steigenberger"]) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                amount: baseTotal
            })
        })
        .then(response => response.json())
        .then(data => {
            applyCouponBtn.innerHTML = 'Apply';
            applyCouponBtn.disabled = false;
            
            couponMessage.classList.remove('d-none', 'text-success', 'text-danger');
            
            if (data.valid) {
                currentCouponDiscount = data.discount;
                couponMessage.innerHTML = '<i class="fa fa-circle-check mr-5"></i>' + data.message;
                couponMessage.classList.add('text-success');
                
                couponRow.style.display = 'flex';
                couponDiscountDisplay.innerHTML = '-$' + data.discount.toLocaleString('en-US', {minimumFractionDigits: 2});
                
                calculateTotal();
            } else {
                currentCouponDiscount = 0;
                couponMessage.innerHTML = '<i class="fa fa-circle-xmark mr-5"></i>' + data.message;
                couponMessage.classList.add('text-danger');
                couponRow.style.display = 'none';
                calculateTotal();
            }
        })
        .catch(error => {
            console.error('Coupon Error:', error);
            applyCouponBtn.innerHTML = 'Apply';
            applyCouponBtn.disabled = false;
        });
    });

    // Initialize layout
    calculateTotal();
});
</script>
@endsection
