<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteName }} | {{ $pageTitle ?? 'Heritage Hotel' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --primary-color: {{ branch_or_hotel('primary_color', '#6B4E37') }};
            --font-heading: 'Cormorant Garamond', serif;
            --font-body: 'Lora', serif;
        }
        
        body {
            font-family: var(--font-body);
            background-color: #F8F5F1;
            color: #2D241E;
        }
        
        .heading-font {
            font-family: var(--font-heading);
        }

        .heritage-nav {
            background-color: rgba(248, 245, 241, 0.95);
            border-bottom: 1px solid rgba(107, 78, 55, 0.1);
        }

        .fade-in {
            opacity: 0;
            transition: opacity 1.2s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
        }

        .ornament {
            display: inline-block;
            width: 50px;
            height: 20px;
            background-image: url("data:image/svg+xml,%3Csvg width='50' height='20' viewBox='0 0 50 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M25 0L28 7H22L25 0ZM25 20L22 13H28L25 20ZM0 10L7 13V7L0 10ZM50 10L43 7V13L50 10Z' fill='%236B4E37' fill-opacity='0.3'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #F8F5F1; }
        ::-webkit-scrollbar-thumb { background: var(--primary-color); }
    </style>
    @stack('styles')
</head>
<body class="antialiased">
    
    <!-- Header -->
    <header class="heritage-nav py-6 px-6 md:px-12 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center max-w-7xl">
            <div class="flex items-center gap-12">
                <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="text-3xl font-bold heading-font italic">
                    {{ $siteName }}
                </a>
                
                <nav class="hidden lg:flex items-center gap-8">
                    <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="text-sm font-medium hover:text-[var(--primary-color)] transition">{{ __('nav.home') }}</a>
                    <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="text-sm font-medium hover:text-[var(--primary-color)] transition">{{ __('nav.rooms') }}</a>
                    <a href="{{ $branch ? route('branch.about', $branch->slug) : route('about') }}" class="text-sm font-medium hover:text-[var(--primary-color)] transition">{{ __('nav.about') }}</a>
                    <a href="{{ $branch ? route('branch.contact', $branch->slug) : route('contact') }}" class="text-sm font-medium hover:text-[var(--primary-color)] transition">{{ __('nav.contact') }}</a>
                </nav>
            </div>

            <div class="flex items-center gap-8">
                <div class="hidden md:flex items-center gap-4 text-xs tracking-widest">
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'font-bold' : 'opacity-50' }}">EN</a>
                    <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'font-bold' : 'opacity-50' }}">AR</a>
                </div>

                @auth
                    <a href="{{ route('my-account') }}" class="text-sm font-medium hover:text-[var(--primary-color)]">
                        {{ __('nav.my_account') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 border border-[var(--primary-color)] text-[var(--primary-color)] text-sm hover:bg-[var(--primary-color)] hover:text-white transition">
                        {{ __('nav.login') }}
                    </a>
                @endauth

                <button class="lg:hidden text-2xl">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D241E] text-[#F8F5F1] py-20 px-6">
        <div class="container mx-auto max-w-7xl text-center">
            <div class="ornament mb-8"></div>
            <h2 class="text-4xl font-bold heading-font italic mb-8">{{ $siteName }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16 text-sm opacity-80">
                <div>
                    <h4 class="font-bold uppercase tracking-widest mb-4">{{ __('frontend.address') }}</h4>
                    <p>{{ $branch->address ?? $hotel->address ?? 'Heritage Street, Old City' }}</p>
                </div>
                <div>
                    <h4 class="font-bold uppercase tracking-widest mb-4">{{ __('frontend.reservation') }}</h4>
                    <p>{{ $branch->phone ?? $hotel->phone ?? '+1 (000) 000-000' }}</p>
                    <p>{{ $branch->email ?? $hotel->email ?? 'heritage@hotel.com' }}</p>
                </div>
                <div>
                    <h4 class="font-bold uppercase tracking-widest mb-4">{{ __('frontend.social') }}</h4>
                    <div class="flex justify-center gap-6 mt-4">
                        <a href="#" class="hover:text-[var(--primary-color)]"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="hover:text-[var(--primary-color)]"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="hover:text-[var(--primary-color)]"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10 text-xs opacity-50 tracking-widest uppercase">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. {{ __('frontend.all_rights_reserved') }}.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
