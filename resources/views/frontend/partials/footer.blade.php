<!-- Footer -->
<footer class="footer">
    <!-- top -->
    <div class="top">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-30">
                    <div class="item">
                        <div class="logo"><img src="{{ asset($settings['site_logo'] ?? 'assets/frontend/img/logo.png') }}" alt=""></div>
                        <p>{{ $settings['meta_description'] ?? 'Experience luxury and comfort in our world-class hotel rooms.' }}</p>
                        <div class="social-icons">
                            <ul class="list-inline">
                                @if(!empty($settings['instagram_url'])) <li><a href="{{ $settings['instagram_url'] }}"><i class="fa-brands fa-instagram"></i></a></li> @endif
                                @if(!empty($settings['twitter_url'])) <li><a href="{{ $settings['twitter_url'] }}"><i class="fa-brands fa-twitter"></i></a></li> @endif
                                @if(!empty($settings['facebook_url'])) <li><a href="{{ $settings['facebook_url'] }}"><i class="fa-brands fa-facebook-f"></i></a></li> @endif
                                @if(!empty($settings['youtube_url'])) <li><a href="{{ $settings['youtube_url'] }}"><i class="fa-brands fa-youtube"></i></a></li> @endif
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 offset-md-1 mb-30">
                    <div class="item">
                        <h3>{{ __('frontend.contact_us') }}</h3>
                        <p>{{ $settings['contact_address'] ?? 'Royal Palm Blvd, Marrakech, Morocco' }}</p>
                        <div class="phone"><a href="tel:{{ $settings['contact_phone'] ?? '' }}">{{ $settings['contact_phone'] ?? '+1 234 567 8910' }}</a></div>
                        <div class="mail"><a href="mailto:{{ $settings['contact_email'] ?? '' }}">{{ $settings['contact_email'] ?? 'hi@rixoshotel.com' }}</a></div>
                    </div>
                </div>
                <div class="col-md-4 mb-30">
                    <div class="item">
                        <h3>{{ __('frontend.subscribe') }}</h3>
                        <p>{{ __('frontend.subscribe_desc') }}</p>
                        <div class="newsletter">
                            <form action="#">
                                <input type="email" placeholder="{{ __('frontend.email_address') }}" required>
                                <button type="submit"><i class="fa-light fa-arrow-right"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bottom -->
    <div class="bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="links">
                        <ul>
                            <li><a href="{{ url('/') }}">{{ __('frontend.home') }}</a></li>
                            <li><a href="{{ url('/about') }}">{{ __('frontend.about') }}</a></li>
                            <li><a href="{{ url('/services') }}">{{ __('frontend.services') }}</a></li>
                            <li><a href="{{ url('/rooms') }}">{{ __('frontend.rooms') }}</a></li>
                            <li><a href="{{ url('/contact') }}">{{ __('frontend.contact') }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 text-end">
                    <p>{{ __('frontend.copyright') }} {{ date('Y') }} {{ __('frontend.by') }} <a href="#">{{ $settings['site_name'] ?? 'Rixos' }}</a></p>
                </div>
            </div>
        </div>
    </div>
</footer>
