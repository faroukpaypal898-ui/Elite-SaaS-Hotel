<!-- Navbar Top -->
<div class="navbar-top">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="widget mr-30"><a href="tel:{{ $settings['contact_phone'] ?? '' }}"><i class="fa-solid fa-phone"></i>{{ $settings['contact_phone'] ?? '+1 234 567 8910' }}</a></div>
                <div class="widget"><a href="mailto:{{ $settings['contact_email'] ?? '' }}"><i class="fa-solid fa-envelope"></i>{{ $settings['contact_email'] ?? 'hi@rixoshotel.com' }}</a></div>
            </div>
            <div class="col-md-6 text-end">
                <div class="social">
                    <ul class="list-inline">
                        @if(!empty($settings['youtube_url'])) <li class="list-inline-item"><a href="{{ $settings['youtube_url'] }}"><i class="fa-brands fa-youtube"></i></a></li> @endif
                        @if(!empty($settings['linkedin_url'])) <li class="list-inline-item"><a href="{{ $settings['linkedin_url'] }}"><i class="fa-brands fa-linkedin-in"></i></a></li> @endif
                        @if(!empty($settings['facebook_url'])) <li class="list-inline-item"><a href="{{ $settings['facebook_url'] }}"><i class="fa-brands fa-facebook-f"></i></a></li> @endif
                        @if(!empty($settings['twitter_url'])) <li class="list-inline-item"><a href="{{ $settings['twitter_url'] }}"><i class="fa-brands fa-twitter"></i></a></li> @endif
                        @if(!empty($settings['instagram_url'])) <li class="list-inline-item"><a href="{{ $settings['instagram_url'] }}"><i class="fa-brands fa-instagram"></i></a></li> @endif
                        
                        <!-- Language Switcher -->
                        <li class="list-inline-item ms-3 border-start ps-3">
                            <div class="dropdown">
                                <a href="#" class="dropdown-toggle text-white extra-small uppercase letter-spacing-1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-light fa-globe mr-5"></i> {{ strtoupper(app()->getLocale()) }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary shadow-lg">
                                    <li>
                                        <form action="{{ route('locale.switch') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="locale" value="en">
                                            <button type="submit" class="dropdown-item py-2 {{ app()->getLocale() == 'en' ? 'active bg-gold' : 'text-white' }}">
                                                ENGLISH
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('locale.switch') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="locale" value="ar">
                                            <button type="submit" class="dropdown-item py-2 {{ app()->getLocale() == 'ar' ? 'active bg-gold' : 'text-white' }}">
                                                العربية (ARABIC)
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('locale.switch') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="locale" value="fr">
                                            <button type="submit" class="dropdown-item py-2 {{ app()->getLocale() == 'fr' ? 'active bg-gold' : 'text-white' }}">
                                                FRANÇAIS (FRENCH)
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <!-- Logo -->
        <div class="logo-wrapper">
            <a class="logo" href="{{ url('/') }}"> 
                <img src="{{ !empty($settings['site_logo']) ? (str_starts_with($settings['site_logo'], 'http') ? $settings['site_logo'] : asset($settings['site_logo'])) : asset('assets/frontend/img/logo.png') }}" class="logo-img" alt="Logo" onerror="this.src='{{ asset('assets/frontend/img/logo.png') }}'"> 
            </a>
        </div>
        <!-- Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"><i class="fa-light fa-bars"></i></span> </button>
        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbar">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"> <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ url('/') }}">{{ __('frontend.home') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ url('/about') }}">{{ __('frontend.about') }}</a></li>
                <li class="nav-item"> <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ url('/rooms') }}">{{ __('frontend.rooms') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ url('/services') }}">{{ __('frontend.services') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">{{ __('frontend.contact') }}</a></li>
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('frontend.my_account') }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ 
                                    auth()->user()->hasRole('Super Admin') 
                                        ? route('superadmin.dashboard') 
                                        : (auth()->user()->isAdmin() 
                                            ? route('admin.dashboard', ['subdomain' => request()->route('subdomain') ?? auth()->user()->hotel->subdomain ?? '']) 
                                            : route('my-account', ['subdomain' => request()->route('subdomain') ?? auth()->user()->hotel->subdomain ?? ''])) 
                                }}">{{ __('frontend.dashboard') }}</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">{{ __('frontend.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">{{ __('frontend.login') }}</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">{{ __('frontend.register') }}</a></li>
                @endauth
            </ul>
            <div class="navbar-right px-15">
                <a class="button px-30" href="{{ url('/rooms') }}"><i class="fa-solid fa-calendar-check mr-5"></i> {{ __('frontend.book_now') }}</a>
            </div>
        </div>
    </div>
</nav>
