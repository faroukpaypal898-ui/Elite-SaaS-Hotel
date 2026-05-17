<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteName }} | {{ $pageTitle ?? 'Boutique Hotel' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --primary-color: {{ branch_or_hotel('primary_color', '#1A1A2E') }};
            --font-heading: 'Space Grotesk', sans-serif;
            --font-body: 'Inter', sans-serif;
        }
        
        body {
            font-family: var(--font-body);
            background-color: #fff;
            color: #1a1a1a;
        }
        
        .heading-font {
            font-family: var(--font-heading);
        }

        .text-outline {
            -webkit-text-stroke: 1px #1a1a1a;
            color: transparent;
        }

        .boutique-nav {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .boutique-nav.scrolled {
            background-color: #fff;
            padding-top: 1rem;
            padding-bottom: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--primary-color); }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee {
            display: flex;
            white-space: nowrap;
            overflow: hidden;
        }
        .marquee-content {
            display: flex;
            animation: marquee 30s linear infinite;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased overflow-x-hidden">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 w-full z-50 boutique-nav py-8 px-6 md:px-12 flex justify-between items-center bg-transparent">
        <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="text-2xl font-bold heading-font tracking-tighter">
            {{ strtoupper($siteName) }}<span class="text-[var(--primary-color)]">.</span>
        </a>

        <div class="hidden md:flex items-center gap-10">
            <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" class="text-sm font-semibold uppercase tracking-widest hover:text-[var(--primary-color)] transition">{{ __('frontend.home') }}</a>
            <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="text-sm font-semibold uppercase tracking-widest hover:text-[var(--primary-color)] transition">{{ __('frontend.rooms') }}</a>
            <a href="{{ $branch ? route('branch.about', $branch->slug) : route('about') }}" class="text-sm font-semibold uppercase tracking-widest hover:text-[var(--primary-color)] transition">{{ __('frontend.about') }}</a>
            <a href="{{ $branch ? route('branch.contact', $branch->slug) : route('contact') }}" class="text-sm font-semibold uppercase tracking-widest hover:text-[var(--primary-color)] transition">{{ __('frontend.contact') }}</a>
        </div>

        <div class="flex items-center gap-6">
            <div class="hidden lg:flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-[var(--primary-color)]' : 'text-slate-400' }}">EN</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'text-[var(--primary-color)]' : 'text-slate-400' }}">AR</a>
            </div>
            
            @auth
                <a href="{{ route('my-account') }}" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-[var(--primary-color)] hover:text-white transition">
                    <i class="fa-solid fa-user"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="px-6 py-2 bg-slate-900 text-white text-xs font-bold uppercase tracking-widest hover:bg-[var(--primary-color)] transition rounded-full">
                    {{ __('frontend.book_now') }}
                </a>
            @endauth

            <button class="md:hidden text-2xl">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-24 px-6">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-16 mb-24">
                <div class="md:col-span-2">
                    <h2 class="text-5xl md:text-7xl font-bold heading-font tracking-tighter mb-8">
                        {{ strtoupper($siteName) }}<span class="text-[var(--primary-color)]">.</span>
                    </h2>
                    <p class="text-slate-400 max-w-md text-lg leading-relaxed">
                        {{ $branch->description ?? $hotel->description ?? 'Experience urban luxury in the heart of the city.' }}
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-[0.3em] text-[var(--primary-color)] mb-8">{{ __('frontend.explore') }}</h4>
                    <ul class="space-y-4 text-sm font-medium text-slate-400">
                        <li><a href="{{ route('rooms.index') }}" class="hover:text-white transition">{{ __('frontend.rooms_suites') }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">{{ __('frontend.about_us') }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">{{ __('frontend.contact_us') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('frontend.privacy_policy') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-[0.3em] text-[var(--primary-color)] mb-8">{{ __('frontend.contact') }}</h4>
                    <ul class="space-y-4 text-sm font-medium text-slate-400">
                        <li>{{ $branch->address ?? $hotel->address ?? 'City Center, Urban District' }}</li>
                        <li>{{ $branch->phone ?? $hotel->phone ?? '+1 (000) 000-000' }}</li>
                        <li>{{ $branch->email ?? $hotel->email ?? 'hello@hotel.com' }}</li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center gap-8 pt-8 border-t border-slate-800 text-xs font-bold uppercase tracking-widest text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All Rights Reserved.</p>
                <div class="flex gap-8">
                    <a href="#" class="hover:text-white transition">Instagram</a>
                    <a href="#" class="hover:text-white transition">Facebook</a>
                    <a href="#" class="hover:text-white transition">X / Twitter</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nav = document.querySelector('.boutique-nav');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            });

            // Intersection Observer for fade-in animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
