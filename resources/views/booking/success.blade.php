@extends('layouts.frontend')

@section('title', __('frontend.booking_successful') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="6" data-background="{{ asset('assets/frontend/img/banner/06.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle">{{ __('frontend.confirmation') }}</div>
                <div class="title">{{ __('frontend.booking_successful') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Success Section -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="success-icon mb-30">
                    <i class="fa-solid fa-circle-check text-warning" style="font-size: 80px;"></i>
                </div>
                <h2 class="section-title">{{ __('frontend.thank_you_reservation') }}</h2>
                <p class="mb-40">{{ __('frontend.booking_received_processed') }}</p>

                <div class="booking-summary-card bg-darkgray p-40 rounded border border-secondary text-left mb-40">
                    <div class="row align-items-center mb-30">
                        <div class="col-md-6">
                            <h5 class="white mb-0">{{ __('frontend.booking_number') }}: <span class="text-warning">{{ $booking->booking_number }}</span></h5>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <span class="badge bg-warning text-dark px-3 py-2">{{ __('frontend.confirmed') ?? 'Confirmed' }}</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-white mb-5"><i class="fa-light fa-bed-front mr-2"></i> {{ __('frontend.room') ?? 'Room' }}: <strong>{{ $booking->variant->room->name }}</strong></p>
                            <p class="text-white mb-5"><i class="fa-light fa-layer-group mr-2"></i> {{ __('frontend.variant') ?? 'Type' }}: <strong>{{ $booking->variant->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-white mb-5"><i class="fa-light fa-calendar-heart mr-2"></i> {{ __('frontend.check_in') }}: <strong>{{ $booking->check_in }}</strong></p>
                            <p class="text-white mb-5"><i class="fa-light fa-calendar-check mr-2"></i> {{ __('frontend.check_out') }}: <strong>{{ $booking->check_out }}</strong></p>
                        </div>
                    </div>

                    <div class="mt-30 pt-20 border-top border-secondary text-right">
                        <h4 class="white">{{ __('frontend.total_paid') }}: <span class="text-warning">${{ number_format($booking->total_amount, 2) }}</span></h4>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ url('/') }}" class="button-3 mr-15">{{ __('frontend.return_home') }}</a>
                    <a href="{{ route('my-account') }}" class="button-3 outline">{{ __('frontend.view_my_bookings') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
