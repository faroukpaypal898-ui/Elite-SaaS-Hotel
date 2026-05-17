@extends('layouts.frontend')

@section('title', __('frontend.about_us') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/banner/20.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="subtitle">{{ $settings['site_name'] ?? 'Rixos' }}</div>
                <div class="title">{{ __('frontend.about_hotel') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- About-->
<section class="about section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-12 mb-15">
                <div class="section-subtitle">{{ __('frontend.about_us') }}</div>
                <div class="section-title">{{ __('frontend.about_tagline') }}</div>
                <p>{!! __('frontend.about_welcome_text') !!}</p>
                <p class="mb-40">{{ __('frontend.about_lorem') }}</p> 
                <a href="{{ route('rooms.index') }}" class="button-3 mb-15">{{ __('frontend.rooms_suites') }}</a>
                <div class="phone"><a href="tel:{{ $settings['contact_phone'] ?? '' }}"><i class="fa-light fa-phone"></i>{{ $settings['contact_phone'] ?? '+1 234 567 8910' }}</a></div>
            </div>
            <div class="col-lg-3 offset-lg-1 col-md-6 mb-20 mt-45"> 
                <img class="rounded-2 animation-float1" src="{{ asset('assets/frontend/img/about01.jpg') }}" alt=""> 
            </div>
            <div class="col-lg-3 col-md-6 mb-20"> 
                <img class="rounded-2 animation-float2" src="{{ asset('assets/frontend/img/about02.jpg') }}" alt=""> 
            </div>
        </div>
    </div>
</section>

<!-- Team -->
<section class="team section-padding bg-darkgray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center mb-20">
                <div class="section-subtitle">{{ __('frontend.our_experts') }}</div>
                <div class="section-title white">{{ __('frontend.meet_the_team') }}</div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="img"> <img src="{{ asset('assets/frontend/img/team/b.jpg') }}" alt="" class="img-cover">
                            <div class="social-icons">
                                <a href="#"> <i class="fab fa-facebook-f"></i> </a>
                                <a href="#"> <i class="fab fa-x-twitter"></i> </a>
                                <a href="#"> <i class="fab fa-instagram"></i> </a>
                                <a href="#"> <i class="fab fa-linkedin-in"></i> </a>
                            </div>
                        </div>
                        <div class="info">
                            <h5>Jesica Brown</h5>
                            <p>{{ __('frontend.front_office') }}</p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="img"> <img src="{{ asset('assets/frontend/img/team/c.jpg') }}" alt="" class="img-cover">
                            <div class="social-icons">
                                <a href="#"> <i class="fab fa-facebook-f"></i> </a>
                                <a href="#"> <i class="fab fa-x-twitter"></i> </a>
                                <a href="#"> <i class="fab fa-instagram"></i> </a>
                                <a href="#"> <i class="fab fa-linkedin-in"></i> </a>
                            </div>
                        </div>
                        <div class="info">
                            <h5>Eleanor Arya</h5>
                            <p>{{ __('frontend.administrator') }}</p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="img"> <img src="{{ asset('assets/frontend/img/team/d.jpg') }}" alt="" class="img-cover">
                            <div class="social-icons">
                                <a href="#"> <i class="fab fa-facebook-f"></i> </a>
                                <a href="#"> <i class="fab fa-x-twitter"></i> </a>
                                <a href="#"> <i class="fab fa-instagram"></i> </a>
                                <a href="#"> <i class="fab fa-linkedin-in"></i> </a>
                            </div>
                        </div>
                        <div class="info">
                            <h5>Sophia Mia</h5>
                            <p>{{ __('frontend.receptionist') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Amenities -->
<section class="amenities section-padding">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-4 col-md-12 mb-30">
                <div class="section-subtitle">{{ __('frontend.hotel_services') }}</div>
                <div class="section-title">{{ __('frontend.amenities') }}</div>
                <p class="mb-25">{{ __('frontend.amenity_description') }}</p> 
                <a href="{{ route('services') }}" class="button-3">{{ __('frontend.all_amenities') }}</a>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="item hover-box mb-25">
                            <div class="cont up">
                                <div class="icon"> <i class="fa-thin fa-truck-plane"></i> </div>
                                <div class="text">
                                    <h5>{{ __('frontend.pickup_drop') }}</h5>
                                    <p>{{ __('frontend.amenity_lorem') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="item hover-box mb-25">
                            <div class="cont up">
                                <div class="icon"> <i class="fa-thin fa-circle-parking"></i> </div>
                                <div class="text">
                                    <h5>{{ __('frontend.parking_space') }}</h5>
                                    <p>{{ __('frontend.amenity_lorem') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="item hover-box mb-25">
                            <div class="cont up">
                                <div class="icon"> <i class="fa-thin fa-bed-front"></i> </div>
                                <div class="text">
                                    <h5>{{ __('frontend.room_service') }}</h5>
                                    <p>{{ __('frontend.amenity_lorem') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
