@extends('guest-themes.luxury.layout')

@section('title', __('frontend.my_account') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@push('styles')
<style>
    /* Premium Dashboard Styles */
    .dashboard-wrapper {
        padding: 100px 0;
        background: #0d0d0d;
    }

    /* Professional Glass Sidebar */
    .luxury-sidebar {
        background: rgba(27, 27, 27, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 24px;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    }

    /* Membership Card Aesthetic */
    .membership-card {
        background: linear-gradient(135deg, #1b1b1b 0%, #2c2c2c 100%);
        padding: 40px 30px;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(189, 148, 90, 0.2);
    }

    .membership-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(189, 148, 90, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .membership-avatar {
        width: 90px;
        height: 90px;
        border: 3px solid #BD945A;
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #BD945A;
        color: #fff;
        font-size: 36px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(189, 148, 90, 0.3);
        text-transform: uppercase;
    }

    .membership-info h5 {
        color: #fff;
        margin-bottom: 5px;
        letter-spacing: 1px;
        font-family: 'Gilda Display', serif;
    }

    .membership-info p {
        color: #BD945A;
        font-size: 13px;
        margin-bottom: 0;
        font-weight: 500;
    }

    /* Sidebar Navigation */
    .sidebar-nav {
        padding: 30px 20px;
    }

    .sidebar-nav .nav-link {
        color: rgba(255,255,255,0.6);
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 8px;
        transition: all 0.4s ease;
        display: flex;
        align-items: center;
        font-weight: 500;
        border: 1px solid transparent;
    }

    .sidebar-nav .nav-link i {
        margin-right: 12px;
        font-size: 18px;
        transition: all 0.4s ease;
    }

    .sidebar-nav .nav-link:hover, 
    .sidebar-nav .nav-link.active {
        background: rgba(189, 148, 90, 0.1);
        color: #BD945A;
        border-color: rgba(189, 148, 90, 0.2);
    }

    .sidebar-nav .nav-link.active i {
        color: #BD945A;
        text-shadow: 0 0 10px rgba(189, 148, 90, 0.5);
    }

    /* Premium Booking Cards */
    .luxury-booking-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        margin-bottom: 30px;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
    }

    .luxury-booking-card:hover {
        transform: translateY(-8px);
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(189, 148, 90, 0.3);
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
    }

    .booking-thumb {
        width: 300px;
        position: relative;
        overflow: hidden;
    }

    .booking-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }

    .luxury-booking-card:hover .booking-thumb img {
        transform: scale(1.1);
    }

    .booking-content {
        flex: 1;
        padding: 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .booking-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .booking-id {
        font-size: 11px;
        color: #BD945A;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .premium-badge {
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .badge-pending { background: rgba(189, 148, 90, 0.15); color: #BD945A; border: 1px solid rgba(189, 148, 90, 0.3); }
    .badge-confirmed { background: rgba(40, 167, 69, 0.15); color: #28a745; border: 1px solid rgba(40, 167, 69, 0.3); }
    .badge-cancelled { background: rgba(220, 53, 69, 0.15); color: #dc3545; border: 1px solid rgba(220, 53, 69, 0.3); }

    .booking-title {
        font-family: 'Gilda Display', serif;
        font-size: 26px;
        color: #fff;
        margin-bottom: 5px;
    }

    .booking-variant {
        color: rgba(255,255,255,0.4);
        font-size: 14px;
        margin-bottom: 20px;
    }

    .booking-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid rgba(255,255,255,0.05);
        padding-top: 20px;
    }

    .booking-dates {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .date-item span {
        display: block;
        font-size: 10px;
        color: rgba(255,255,255,0.3);
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .date-item strong {
        color: #fff;
        font-size: 15px;
    }

    .booking-price {
        text-align: right;
    }

    .booking-price span {
        display: block;
        font-size: 10px;
        color: rgba(255,255,255,0.3);
    }

    .booking-price h4 {
        color: #BD945A;
        margin-bottom: 0;
        font-weight: 700;
    }

    .btn-cancel-request {
        background: transparent;
        border: 1px solid rgba(220, 53, 69, 0.3);
        color: #dc3545;
        padding: 5px 15px;
        border-radius: 8px;
        font-size: 11px;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .btn-cancel-request:hover {
        background: rgba(220, 53, 69, 0.1);
        border-color: #dc3545;
    }

    /* Luxury Input Overrides */
    .luxury-input-group {
        display: flex;
        align-items: stretch;
        width: 100%;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .luxury-input-group:focus-within {
        border-color: #BD945A;
        box-shadow: 0 0 20px rgba(189, 148, 90, 0.15);
        background: rgba(189, 148, 90, 0.05);
    }

    .luxury-input-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 20px;
        color: #BD945A;
        font-size: 18px;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-control-luxury {
        background: transparent !important;
        border: none !important;
        height: 60px !important;
        color: #fff !important;
        padding: 0 25px !important;
        width: 100%;
        font-weight: 500 !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* Standard Luxury Input (Non-grouped) */
    .form-control-luxury-standard {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 12px !important;
        height: 60px !important;
        padding: 0 25px !important;
        transition: all 0.3s ease !important;
        color: #fff !important;
    }

    .form-control-luxury-standard:focus {
        border-color: #BD945A !important;
        background: rgba(189, 148, 90, 0.05) !important;
        box-shadow: 0 0 20px rgba(189, 148, 90, 0.15) !important;
    }

    .form-control-luxury-standard:disabled {
        background: rgba(255, 255, 255, 0.01) !important;
        border-color: rgba(255, 255, 255, 0.05) !important;
        color: rgba(255, 255, 255, 0.4) !important;
        cursor: not-allowed;
    }

    .btn-luxury-submit {
        background: #BD945A;
        color: #fff;
        border: none;
        padding: 15px 40px;
        border-radius: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 12px;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px rgba(189, 148, 90, 0.2);
    }

    .btn-luxury-submit:hover {
        background: #a6814d;
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(189, 148, 90, 0.4);
    }

    /* Luxury Confirmation Modal */
    .luxury-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .luxury-modal-backdrop.show {
        display: flex;
        opacity: 1;
    }

    .luxury-modal-card {
        background: rgba(27, 27, 27, 0.9);
        border: 1px solid rgba(189, 148, 90, 0.3);
        border-radius: 24px;
        width: 100%;
        max-width: 500px;
        padding: 50px;
        text-align: center;
        transform: scale(0.8);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 50px 100px rgba(0,0,0,0.8);
    }

    .luxury-modal-backdrop.show .luxury-modal-card {
        transform: scale(1);
    }

    .modal-icon-wrapper {
        width: 80px;
        height: 80px;
        background: rgba(189, 148, 90, 0.1);
        border: 2px solid #BD945A;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        color: #BD945A;
        font-size: 30px;
        animation: modalPulse 2s infinite;
    }

    @keyframes modalPulse {
        0% { box-shadow: 0 0 0 0 rgba(189, 148, 90, 0.4); }
        70% { box-shadow: 0 0 0 20px rgba(189, 148, 90, 0); }
        100% { box-shadow: 0 0 0 0 rgba(189, 148, 90, 0); }
    }

    .luxury-modal-title {
        font-family: 'Gilda Display', serif;
        color: #fff;
        font-size: 28px;
        margin-bottom: 15px;
    }

    .luxury-modal-text {
        color: rgba(255,255,255,0.6);
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 40px;
    }

    .modal-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .btn-modal-cancel {
        background: transparent;
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-modal-cancel:hover {
        background: rgba(255,255,255,0.05);
        border-color: rgba(255,255,255,0.2);
    }

    .btn-modal-confirm {
        background: #BD945A;
        border: none;
        color: #fff;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(189, 148, 90, 0.2);
    }

    .btn-modal-confirm:hover {
        background: #a6814d;
        transform: translateY(-2px);
    }

    /* Mobile Adaptivity */
    @media (max-width: 991px) {
        .luxury-booking-card {
            flex-direction: column;
        }
        .booking-thumb {
            width: 100%;
            height: 200px;
        }
    }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="6" data-background="{{ asset('assets/frontend/img/banner/15.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle animate-box" data-animate-effect="fadeInUp">{{ __('frontend.welcome_back') }}</div>
                <div class="title animate-box" data-animate-effect="fadeInUp">{{ __('frontend.guest_dashboard') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="dashboard-wrapper">
    <div class="container">
        <div class="row">
            <!-- Sidebar / Membership Card -->
            <div class="col-lg-3 col-md-12 mb-40">
                <div class="luxury-sidebar animate-box" data-animate-effect="fadeInLeft">
                    <div class="membership-card text-center">
                        <div class="membership-avatar shadow-lg">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="membership-info">
                            <h5>{{ auth()->user()->name }}</h5>
                            <p class="mb-5"><i class="fa-light fa-crown mr-5"></i> {{ __('frontend.elite_member') }}</p>
                            <p class="text-[10px] font-black text-warning uppercase tracking-widest mt-2"><i class="fa-solid fa-star mr-1"></i> {{ auth()->user()->loyalty_points_balance }} {{ __('frontend.points') }}</p>
                            <p class="extra-small opacity-50"><i class="fa-brands fa-whatsapp mr-5"></i> {{ auth()->user()->whatsapp_phone ?? __('frontend.no_whatsapp') }}</p>
                        </div>
                    </div>
                    
                    <div class="sidebar-nav">
                        <ul class="nav flex-column border-0" id="dashTabs" role="tablist">
                            <li class="nav-item w-100">
                                <a class="nav-link active border-0" id="res-tab" data-bs-toggle="tab" href="#reservations" role="tab">
                                     <i class="fa-light fa-calendar-star"></i> {{ __('frontend.my_reservations') }}
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link border-0" id="prof-tab" data-bs-toggle="tab" href="#profile-settings" role="tab">
                                    <i class="fa-light fa-user-crown"></i> {{ __('frontend.profile_settings') }}
                                </a>
                            </li>
                            <li class="mt-20 pt-20 border-top border-secondary mx-20">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-transparent border-0 text-danger p-0 w-100 text-start opacity-75 hover-opacity-100" style="padding: 10px 0 10px 20px !important;">
                                        <i class="fa-light fa-power-off mr-10"></i> {{ __('frontend.sign_out') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 col-md-12 tab-content" id="dashTabsContent">
                <!-- Reservations Tab -->
                <div class="tab-pane fade show active" id="reservations" role="tabpanel">
                    <div class="d-flex align-items-center justify-content-between mb-40 px-30">
                        <div>
                            <h2 class="white mb-5" style="font-family: 'Gilda Display', serif;">{{ __('frontend.your_luxury_stays') }}</h2>
                            <p class="extra-small text-muted mb-0">{{ __('frontend.manage_reservations_desc') }}</p>
                        </div>
                        <div class="text-end">
                            <span class="text-warning font-weight-bold d-block h5 mb-0">{{ $bookings->count() }}</span>
                            <span class="text-muted extra-small uppercase">{{ __('frontend.total_stays') }}</span>
                        </div>
                    </div>

                    @forelse($bookings as $booking)
                    <div class="luxury-booking-card animate-box" data-animate-effect="fadeInUp" style="margin-left: 20px; margin-right: 20px;">
                        <div class="booking-thumb">
                            <img src="{{ $booking->variant->room->main_image ? asset('storage/'.$booking->variant->room->main_image) : asset('assets/frontend/img/rooms/'.sprintf('%02d', rand(1,6)).'.jpg') }}" alt="Room">
                        </div>
                        <div class="booking-content">
                            <div class="booking-meta">
                                <span class="booking-id">#{{ $booking->booking_number }}</span>
                                @php
                                    $statusClass = match($booking->status) {
                                        'confirmed' => 'badge-confirmed',
                                        'pending' => 'badge-pending',
                                        'cancel_pending' => 'badge-pending animate-pulse',
                                        'cancelled' => 'badge-cancelled',
                                        default => 'badge-pending'
                                    };
                                    $statusText = match($booking->status) {
                                        'cancel_pending' => __('frontend.cancellation_requested'),
                                        default => __('frontend.' . $booking->status) ?? ucfirst($booking->status)
                                    };
                                @endphp
                                <span class="premium-badge {{ $statusClass }}">{{ $statusText }}</span>
                            </div>
                            
                            <h3 class="booking-title text-gold">{{ $booking->variant->room->name }}</h3>
                            <p class="booking-variant">{{ $booking->variant->name }}</p>
                            
                            <div class="booking-footer">
                                <div class="booking-dates">
                                    <div class="date-item">
                                        <span>{{ __('frontend.check_in') }}</span>
                                        <strong>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M, Y') }}</strong>
                                    </div>
                                    <div class="date-item">
                                        <span>{{ __('frontend.check_out') }}</span>
                                        <strong>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M, Y') }}</strong>
                                    </div>
                                </div>
                                <div class="booking-price">
                                    <span>{{ __('frontend.total_investment') }}</span>
                                    <h4>${{ number_format($booking->total_amount, 2) }}</h4>
                                    
                                    <div class="d-flex flex-column gap-2 mt-10">
                                        @if($booking->status == 'confirmed' || $booking->status == 'completed')
                                            <a href="{{ route('my-account.invoice', $booking) }}" class="btn-cancel-request text-center" style="border-color: rgba(189, 148, 90, 0.3); color: #BD945A;">
                                                <i class="fa-light fa-file-invoice mr-5"></i> {{ __('frontend.download_invoice') }}
                                            </a>
                                        @endif

                                        @if($booking->status == 'confirmed')
                                        <form action="{{ route('booking.request-cancellation', $booking) }}" method="POST" class="refund-form">
                                            @csrf
                                            <button type="button" class="btn-cancel-request trigger-luxury-modal w-100">{{ __('frontend.request_refund') }}</button>
                                        </form>
                                        @endif
                                    </div>

                                    @if(in_array($booking->status, ['confirmed', 'pending']))
                                    <div class="mt-15">
                                        @if($booking->guestDocuments->count() > 0)
                                            @php $latestDoc = $booking->guestDocuments->last(); @endphp
                                            @if($latestDoc->is_verified)
                                                <span class="text-success extra-small font-weight-bold uppercase"><i class="fa-solid fa-circle-check mr-5"></i> {{ __('frontend.verified') }}</span>
                                            @else
                                                <span class="text-warning extra-small font-weight-bold uppercase"><i class="fa-solid fa-clock-rotate-left mr-5"></i> {{ __('frontend.verification_pending') }}</span>
                                            @endif
                                        @else
                                            <button type="button" class="btn-luxury-submit py-10 px-20 extra-small trigger-checkin-modal" data-booking-id="{{ $booking->id }}">
                                                <i class="fa-light fa-id-card mr-5"></i> {{ __('frontend.self_checkin') }}
                                            </button>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center bg-darkgray p-60 rounded border border-secondary border-dashed animate-box" data-animate-effect="fadeInUp" style="margin: 0 20px;">
                        <i class="fa-light fa-bed-empty text-muted mb-20" style="font-size: 60px;"></i>
                        <h5 class="white">{{ __('frontend.horizon_quiet') }}</h5>
                        <p class="text-muted mb-30">{{ __('frontend.no_active_stays') }}</p>
                        <a href="{{ route('rooms.index') }}" class="button-3">{{ __('frontend.explore_collections') }}</a>
                    </div>
                    @endforelse
                </div>

                <div class="tab-pane fade" id="profile-settings" role="tabpanel">
                    <div class="px-50">
                        <h2 class="white mb-40" style="font-family: 'Gilda Display', serif; padding-left: 20px;">{{ __('frontend.elite_profile_info') }}</h2>
                        <div class="luxury-sidebar p-80" style="padding: 80px 60px !important;">
                            <form action="{{ route('my-account.profile') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-40 px-30">
                                        <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-15 d-block ml-5">{{ __('frontend.name_of_guest') }}</label>
                                        <input type="text" name="name" class="form-control-luxury-standard" value="{{ auth()->user()->name }}" required>
                                    </div>
                                    <div class="col-md-6 mb-40 px-30">
                                        <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-15 d-block ml-5">{{ __('frontend.account_email') }}</label>
                                        <input type="email" class="form-control-luxury-standard" value="{{ auth()->user()->email }}" disabled>
                                    </div>
                                    <div class="col-md-12 mb-50 px-30">
                                        <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-10 d-block ml-5">{{ __('frontend.whatsapp_contact') }}</label>
                                        <div class="luxury-input-group" style="height: 65px;">
                                            <div class="luxury-input-icon" style="padding: 0 25px;">
                                                <i class="fab fa-whatsapp"></i>
                                            </div>
                                            <input type="text" name="whatsapp_phone" class="form-control-luxury" value="{{ auth()->user()->whatsapp_phone }}" required placeholder="+1234567890">
                                        </div>
                                        <p class="extra-small text-muted mt-20 ml-5 opacity-50">{{ __('frontend.whatsapp_concierge_desc') }}</p>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <button type="submit" class="btn-luxury-submit" style="padding: 20px 60px; font-size: 13px;">{{ __('frontend.update_elite_profile') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Scoped Fixes for Dashboard Tabs */
    .tab-content .fade {
        transition: opacity 0.4s linear;
    }
    .rounded-12 { border-radius: 12px; }
    .nav-tabs .nav-link.active {
        background: rgba(189, 148, 90, 0.1) !important;
        border-right: 4px solid #BD945A !important;
        color: #BD945A !important;
    }
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .5; }
    }
</style>

<!-- Luxury Confirmation Modal -->
<div class="luxury-modal-backdrop" id="refundModal">
    <div class="luxury-modal-card">
        <div class="modal-icon-wrapper">
            <i class="fa-light fa-circle-exclamation"></i>
        </div>
        <h2 class="luxury-modal-title">{{ __('frontend.initiate_refund') }}</h2>
        <p class="luxury-modal-text">{{ __('frontend.cancellation_stay_desc') }}</p>
        <div class="modal-actions">
            <button type="button" class="btn-modal-cancel" id="closeModal">{{ __('frontend.changed_mind') }}</button>
            <button type="button" class="btn-modal-confirm" id="confirmRefund">{{ __('frontend.proceed_with_request') }}</button>
        </div>
    </div>
</div>

<!-- Luxury Self Check-in Modal -->
<div class="luxury-modal-backdrop" id="checkinModal">
    <div class="luxury-modal-card" style="max-width: 600px;">
        <div class="modal-icon-wrapper">
            <i class="fa-light fa-id-card"></i>
        </div>
        <h2 class="luxury-modal-title">{{ __('frontend.self_checkin') }}</h2>
        <p class="luxury-modal-text">{{ __('frontend.please_upload_id') }}</p>
        
        <form id="checkinForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row text-start mb-30">
                <div class="col-md-12 mb-20 px-30">
                    <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-10 d-block">{{ __('frontend.document_type') }}</label>
                    <select name="document_type" class="form-control-luxury-standard w-100" required>
                        <option value="id_card">{{ __('frontend.id_card') }}</option>
                        <option value="passport">{{ __('frontend.passport') }}</option>
                        <option value="other">{{ __('frontend.other_doc') }}</option>
                    </select>
                </div>
                <div class="col-md-12 px-30">
                    <label class="text-gold extra-small font-weight-bold letter-spacing-1 mb-10 d-block">{{ __('frontend.upload_id') }}</label>
                    <input type="file" name="document_file" class="form-control-luxury-standard w-100" style="padding-top: 15px;" required accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
            
            <div class="modal-actions">
                <button type="button" class="btn-modal-cancel" id="closeCheckinModal">{{ __('frontend.changed_mind') }}</button>
                <button type="submit" class="btn-modal-confirm">{{ __('frontend.upload_securely') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
    /* Modal Scripting */
    document.addEventListener('DOMContentLoaded', function() {
        // Refund Modal Logic
        const refundModal = document.getElementById('refundModal');
        const closeRefundModal = document.getElementById('closeModal');
        const confirmRefund = document.getElementById('confirmRefund');
        let pendingRefundForm = null;

        document.querySelectorAll('.trigger-luxury-modal').forEach(button => {
            button.addEventListener('click', function() {
                pendingRefundForm = this.closest('.refund-form');
                refundModal.classList.add('show');
            });
        });

        closeRefundModal.addEventListener('click', () => {
            refundModal.classList.remove('show');
            pendingRefundForm = null;
        });

        confirmRefund.addEventListener('click', () => {
            if (pendingRefundForm) {
                pendingRefundForm.submit();
            }
        });

        // Self Check-in Modal Logic
        const checkinModal = document.getElementById('checkinModal');
        const closeCheckinModal = document.getElementById('closeCheckinModal');
        const checkinForm = document.getElementById('checkinForm');

        document.querySelectorAll('.trigger-checkin-modal').forEach(button => {
            button.addEventListener('click', function() {
                const bookingId = this.dataset.bookingId;
                // Construct the route manually since we can't easily use route() in JS with dynamic ID
                const action = "{{ route('my-account.checkin', ':id') }}".replace(':id', bookingId);
                checkinForm.action = action;
                checkinModal.classList.add('show');
            });
        });

        closeCheckinModal.addEventListener('click', () => {
            checkinModal.classList.remove('show');
        });

        // Close on backdrop click
        window.addEventListener('click', (e) => {
            if (e.target === refundModal) {
                refundModal.classList.remove('show');
            }
            if (e.target === checkinModal) {
                checkinModal.classList.remove('show');
            }
        });
    });
</script>
@endsection
