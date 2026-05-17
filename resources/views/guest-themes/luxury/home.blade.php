@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Hero Section -->
    <x-guest.hero 
        :title="$siteName" 
        :subtitle="__('frontend.luxury_resort_hotel')"
        :background="asset('assets/frontend/img/slider/1.jpg')">
        <a href="#rooms" class="inline-block mt-8 px-8 py-4 bg-[var(--primary-color)] text-white uppercase tracking-widest text-sm font-bold hover:bg-white hover:text-[var(--primary-color)] transition-all duration-300">
            {{ __('frontend.discover_more') }}
        </a>
    </x-guest.hero>

    <!-- Search Bar -->
    <x-guest.search-bar :branches="$branches" />

    <!-- Welcome Section -->
    <section class="py-24 bg-[#FBF9F6]">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="fade-in-up">
                    <div class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-sm font-bold mb-4">{{ __('frontend.welcome_to') }} {{ $siteName }}</div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-8 leading-tight heading-font text-slate-900">
                        {{ __('frontend.home_subtitle') }}
                    </h2>
                    <p class="text-slate-600 mb-8 leading-relaxed text-lg">
                        {{ $branch->description ?? $hotel->description ?? __('frontend.home_description') }}
                    </p>
                    <a href="{{ $branch ? route('branch.about', $branch->slug) : route('about') }}" class="flex items-center gap-2 text-[var(--primary-color)] font-bold uppercase tracking-widest hover:text-slate-900 transition-colors">
                        {{ __('frontend.read_more') }} <i class="fa-solid fa-arrow-right rtl:rotate-180"></i>
                    </a>
                </div>
                <div class="relative fade-in-up" style="transition-delay: 0.2s">
                    <img src="{{ asset('assets/frontend/img/about/1.jpg') }}" alt="About" class="w-full h-auto shadow-2xl relative z-10" style="border-radius: 4px;">
                    <div class="absolute -bottom-8 -left-8 w-2/3 h-full border-2 border-[var(--primary-color)] z-0 hidden md:block"></div>
                    <div class="absolute -top-8 -right-8 w-1/2 h-1/2 bg-[var(--primary-color)]/10 z-0 hidden md:block"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Rooms -->
    <section id="rooms" class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in-up">
                <div class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-sm font-bold mb-4">{{ __('frontend.accommodation') }}</div>
                <h2 class="text-4xl md:text-5xl font-bold heading-font text-slate-900">{{ __('frontend.rooms_suites') }}</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($rooms as $room)
                    <div class="fade-in-up" style="transition-delay: {{ $loop->index * 0.1 }}s">
                        <x-guest.room-card :room="$room" />
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12 fade-in-up">
                <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="inline-block px-8 py-4 border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white uppercase tracking-widest text-sm font-bold transition-all duration-300">
                    {{ __('frontend.view_all_rooms') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Dining Section -->
    <section class="py-24 bg-[#FBF9F6]">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative fade-in-up">
                    <img src="{{ asset('assets/frontend/img/restaurant/1.jpg') }}" alt="Dining" class="w-full h-[600px] object-cover shadow-2xl" style="border-radius: 4px;">
                    <div class="absolute -top-8 -left-8 w-1/2 h-1/2 border-2 border-[var(--primary-color)] z-0 hidden md:block"></div>
                </div>
                <div class="fade-in-up" style="transition-delay: 0.2s">
                    <div class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-sm font-bold mb-4">{{ __('frontend.culinary_experience') }}</div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-8 leading-tight heading-font text-slate-900">
                        {{ __('frontend.dining_title') }}
                    </h2>
                    <p class="text-slate-600 mb-10 leading-relaxed text-lg">
                        {{ __('frontend.dining_description') }}
                    </p>
                    <div class="space-y-6 mb-12">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full border border-[var(--primary-color)] flex items-center justify-center text-[var(--primary-color)]">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">{{ __('frontend.fine_dining') }}</h4>
                                <p class="text-sm text-slate-500">{{ __('frontend.fine_dining_desc') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full border border-[var(--primary-color)] flex items-center justify-center text-[var(--primary-color)]">
                                <i class="fa-solid fa-wine-glass"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">{{ __('frontend.lounge_bar') }}</h4>
                                <p class="text-sm text-slate-500">{{ __('frontend.lounge_bar_desc') }}</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ $branch ? route('branch.dining.index', $branch->slug) : route('dining.index') }}" class="inline-block px-10 py-4 bg-slate-900 text-white uppercase tracking-widest text-xs font-bold hover:bg-[var(--primary-color)] transition-colors">
                        {{ __('frontend.explore_dining') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Parallax Feature -->
    <section class="py-32 relative bg-slate-900 bg-fixed bg-center bg-cover flex items-center justify-center text-center" style="background-image: url('{{ asset('assets/frontend/img/rooms/02.jpg') }}');">
        <div class="absolute inset-0 bg-black/60 z-0"></div>
        <div class="relative z-10 max-w-3xl mx-auto px-6 fade-in-up">
            <i class="fa-solid fa-star text-[var(--primary-color)] text-3xl mb-6"></i>
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 heading-font">
                "{{ __('frontend.quote_text') }}"
            </h2>
            <p class="text-slate-300 tracking-widest uppercase text-sm">- {{ __('frontend.quote_author') }}</p>
        </div>
    </section>

    @if(!$branch && isset($branches) && $branches->count() > 0)
    <!-- Branches Section (Only on Hotel Main Site) -->
    <section class="py-24 bg-[#FBF9F6]">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in-up">
                <div class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-sm font-bold mb-4">{{ __('frontend.our_locations') }}</div>
                <h2 class="text-4xl md:text-5xl font-bold heading-font text-slate-900">{{ __('frontend.explore_branches') }}</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($branches as $b)
                <div class="group relative overflow-hidden h-[400px] fade-in-up" style="transition-delay: {{ $loop->index * 0.1 }}s">
                    <img src="{{ $b->cover_image ? asset('storage/'.$b->cover_image) : asset('assets/frontend/img/slider/1.jpg') }}" alt="{{ $b->name }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <h3 class="text-2xl font-bold text-white mb-2 heading-font">{{ $b->name }}</h3>
                        <p class="text-slate-300 mb-6 flex items-center gap-2"><i class="fa-solid fa-location-dot text-[var(--primary-color)]"></i> {{ $b->city ?? 'Location' }}</p>
                        <a href="{{ route('branch.home', $b->slug) }}" class="inline-block px-6 py-3 border border-[var(--primary-color)] text-white hover:bg-[var(--primary-color)] uppercase tracking-widest text-xs font-bold transition-all duration-300 opacity-0 group-hover:opacity-100">
                            {{ __('frontend.visit_branch') }}
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection
