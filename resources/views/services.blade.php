@extends('layouts.frontend')

@section('title', __('frontend.our_services') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/banner/08.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle">{{ __('frontend.our_services') }}</div>
                <div class="title">{{ __('frontend.hotel_facilities') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities 2 -->
<section class="facilities2 section-padding">
    <div class="container">
        <div class="row mb-30">
            <div class="col-md-12 text-center">
                <div class="section-subtitle">{{ __('frontend.luxury_experience') }}</div>
                <div class="section-title">{{ __('frontend.world_class_facilities') }}</div>
            </div>
        </div>
        
        <div class="row">
            <!-- Restaurant -->
            <div class="col-lg-12 mb-60">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <img src="{{ asset('assets/frontend/img/offers/05.jpg') }}" class="img-fluid rounded shadow" alt="Restaurant">
                    </div>
                    <div class="col-lg-5 offset-lg-1 col-md-12">
                        <div class="section-subtitle">{{ __('frontend.address_of_taste') }}</div>
                        <div class="section-title">{{ __('frontend.restaurant') }}</div>
                        <p class="mb-25">{{ __('frontend.restaurant_desc') }}</p>
                        <ul class="list-unstyled list mb-30">
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.breakfast') }}: 07:00 – 11:00</li>
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.lunch') }}: 12:00 – 14:00</li>
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.dinner') }}: 18:30 – 22:00</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Spa -->
            <div class="col-lg-12 mb-60">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-5 col-md-12 order-2 order-lg-1">
                        <div class="section-subtitle">{{ __('frontend.ways_to_unwind') }}</div>
                        <div class="section-title">{{ __('frontend.spa_wellness') }}</div>
                        <p class="mb-25">{{ __('frontend.spa_desc') }}</p>
                        <ul class="list-unstyled list mb-30">
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.spa_retreat') }}</li>
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.wedding_spa') }}</li>
                        </ul>
                    </div>
                    <div class="col-lg-6 offset-lg-1 col-md-12 order-1 order-lg-2">
                        <img src="{{ asset('assets/frontend/img/offers/06.jpg') }}" class="img-fluid rounded shadow" alt="Spa">
                    </div>
                </div>
            </div>

            <!-- Pool -->
            <div class="col-lg-12">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <img src="{{ asset('assets/frontend/img/offers/07.jpg') }}" class="img-fluid rounded shadow" alt="Pool">
                    </div>
                    <div class="col-lg-5 offset-lg-1 col-md-12">
                        <div class="section-subtitle">{{ __('frontend.indoor_outdoor') }}</div>
                        <div class="section-title">{{ __('frontend.pool_swimming') }}</div>
                        <p class="mb-25">{{ __('frontend.pool_desc') }}</p>
                        <ul class="list-unstyled list mb-30">
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.indoor_pool') }}</li>
                            <li><i class="fa-regular fa-check text-warning mr-2"></i> {{ __('frontend.outdoor_pool') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
