@extends('layouts.frontend')

@section('title', __('frontend.contact_us') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/contact.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="subtitle">{{ __('frontend.get_in_touch') }}</div>
                <div class="title">{{ __('frontend.contact_us') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section class="contact section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12">
                <div class="row mb-30">
                    <div class="col-lg-6 col-md-12 mb-25">
                        <div class="item">
                            <div class="front">
                                <div class="contents"> <span class="fa-thin fa-location-dot"></span>
                                    <h2 class="title">{{ $settings['site_name'] ?? 'Rixos' }}</h2>
                                    <p class="text">{{ $settings['contact_address'] ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-25">
                        <div class="item">
                            <div class="front">
                                <div class="contents"> <span class="fa-thin fa-phone"></span>
                                    <h2 class="title">{{ __('frontend.lets_talk') }}</h2>
                                    <p class="text">{{ __('frontend.phone') }}: {{ $settings['contact_phone'] ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="map">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1573147.7480448114!2d-74.84628175962355!3d41.04009641088412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25856139b3d33%3A0xb2739f33610a08ee!2s1616%20Broadway%2C%20New%20York%2C%20NY%2010019%2C%20Amerika%20Birle%C5%9Fik%20Devletleri!5e0!3m2!1str!2str!4v1646760525018!5m2!1str!2str" width="100%" height="450" style="border:0; border-radius: 5px" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 offset-lg-1 col-md-12">
                <div class="form2-sidebar">
                    <form action="{{ route('contact.store') }}" method="POST" class="form2">
                        @csrf
                        <div class="head">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>{{ __('frontend.get_in_touch') }}!</h5>
                                </div>
                            </div>
                        </div>

                        @if(session('success'))
                            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="cont">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 form-group">
                                    <input type="text" name="name" placeholder="{{ __('frontend.name') }}" required>
                                </div>
                                <div class="col-lg-12 col-md-12 form-group">
                                    <input type="email" name="email" placeholder="{{ __('frontend.email') }}" required>
                                </div>
                                <div class="col-lg-12 col-md-12 form-group">
                                    <input type="text" name="phone" placeholder="{{ __('frontend.phone') }}">
                                </div>
                                <div class="col-md-12 form-group">
                                    <input type="text" name="subject" placeholder="{{ __('frontend.subject') }}">
                                </div>
                                <div class="col-md-12 form-group">
                                    <textarea name="message" id="message" cols="30" rows="4" placeholder="{{ __('frontend.message') }}" required></textarea>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="button-3"><i class="fa-light fa-paper-plane"></i> {{ __('frontend.submit') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
