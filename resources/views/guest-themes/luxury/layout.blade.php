<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName ?? config('app.name') }} - @yield('title', 'Luxury Resort')</title>
    <meta name="description" content="{{ $hotel->meta_description ?? __('frontend.default_meta_desc') }}">
    <meta name="keywords" content="{{ $hotel->meta_keywords ?? 'hotel, resort, luxury, booking' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Fonts: Playfair Display & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- RTL Font Support -->
    @if(in_array(app()->getLocale(), ['ar']))
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    @endif

    <!-- Tailwind CSS (via CDN for theme development) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        theme: {
                            primary: 'var(--primary-color)',
                            bg: '#FBF9F6',
                            text: '#1A1A2E'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary-color: {{ $primaryColor ?? '#C9A961' }};
            @if(in_array(app()->getLocale(), ['ar']))
            --font-heading: 'Cairo', sans-serif;
            --font-body: 'Cairo', sans-serif;
            @else
            --font-heading: 'Playfair Display', serif;
            --font-body: 'Inter', sans-serif;
            @endif
        }
        
        body {
            font-family: var(--font-body);
            background-color: #FBF9F6;
            color: #1A1A2E;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .heading-font {
            font-family: var(--font-heading);
        }

        /* Smooth scrolling */
        html { scroll-behavior: smooth; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #FBF9F6; }
        ::-webkit-scrollbar-thumb { background: var(--primary-color); border-radius: 10px; }

        /* Fade-in Animation utility */
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Navbar Transitions */
        #navbar {
            transition: all 0.3s ease;
        }
        #navbar.scrolled {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        #navbar.scrolled .nav-link {
            color: #1A1A2E;
        }
        #navbar.scrolled .logo-text {
            color: #1A1A2E;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased selection:bg-[var(--primary-color)] selection:text-white">

    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full z-50 py-6 transition-all duration-300 {{ Route::currentRouteName() == 'branch.home' || Route::currentRouteName() == 'home' ? 'text-white' : 'bg-white shadow-sm text-slate-800' }}">
        <div class="container mx-auto px-6 max-w-7xl flex justify-between items-center">
            
            <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="flex items-center gap-3">
                @if(($hotel ?? null) && $hotel->logo)
                    <img src="{{ asset('storage/'.$hotel->logo) }}" alt="Logo" class="h-10 w-auto">
                @endif
                <span class="logo-text text-2xl font-bold tracking-widest uppercase heading-font {{ Route::currentRouteName() == 'branch.home' || Route::currentRouteName() == 'home' ? 'text-white' : 'text-slate-900' }}">
                    {{ $siteName }}
                </span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8 rtl:space-x-reverse">
                <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="nav-link text-sm font-medium tracking-wider uppercase hover:text-[var(--primary-color)] transition">{{ __('frontend.home') }}</a>
                <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="nav-link text-sm font-medium tracking-wider uppercase hover:text-[var(--primary-color)] transition">{{ __('frontend.rooms') }}</a>
                <a href="{{ $branch ? route('branch.about', $branch->slug) : route('about') }}" class="nav-link text-sm font-medium tracking-wider uppercase hover:text-[var(--primary-color)] transition">{{ __('frontend.about') }}</a>
                <a href="{{ $branch ? route('branch.contact', $branch->slug) : route('contact') }}" class="nav-link text-sm font-medium tracking-wider uppercase hover:text-[var(--primary-color)] transition">{{ __('frontend.contact') }}</a>
                
                @auth
                    <a href="{{ route('my-account') }}" class="px-5 py-2 border border-[var(--primary-color)] text-[var(--primary-color)] hover:bg-[var(--primary-color)] hover:text-white transition rounded-none uppercase text-xs tracking-widest font-bold">{{ __('frontend.my_account') }}</a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2 border border-[var(--primary-color)] text-[var(--primary-color)] hover:bg-[var(--primary-color)] hover:text-white transition rounded-none uppercase text-xs tracking-widest font-bold">{{ __('frontend.login') }}</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-2xl" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden fixed inset-0 bg-white z-40 pt-24 px-6">
        <div class="flex flex-col space-y-6 text-center">
            <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="text-xl font-medium uppercase hover:text-[var(--primary-color)]">{{ __('frontend.home') }}</a>
            <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="text-xl font-medium uppercase hover:text-[var(--primary-color)]">{{ __('frontend.rooms') }}</a>
            <a href="{{ $branch ? route('branch.about', $branch->slug) : route('about') }}" class="text-xl font-medium uppercase hover:text-[var(--primary-color)]">{{ __('frontend.about') }}</a>
            <a href="{{ $branch ? route('branch.contact', $branch->slug) : route('contact') }}" class="text-xl font-medium uppercase hover:text-[var(--primary-color)]">{{ __('frontend.contact') }}</a>
            <button onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="mt-8 text-slate-400"><i class="fa-solid fa-xmark text-3xl"></i></button>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Component -->
    <x-guest.footer :hotel="$hotel" :branch="$branch" />

    <!-- Scripts -->
    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
                nav.classList.remove('py-6', 'text-white');
            } else {
                nav.classList.remove('scrolled');
                nav.classList.add('py-6');
                @if(Route::currentRouteName() == 'branch.home' || Route::currentRouteName() == 'home')
                    nav.classList.add('text-white');
                @endif
            }
        });

        // Intersection Observer for Fade-In
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in-up').forEach((el) => observer.observe(el));
    </script>
    @stack('scripts')
</body>
</html>
