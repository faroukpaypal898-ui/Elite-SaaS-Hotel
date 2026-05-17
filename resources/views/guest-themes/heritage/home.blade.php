@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-screen min-h-[700px] flex items-center justify-center text-center px-6 overflow-hidden">
        <div class="absolute inset-0 bg-black">
            <img src="{{ asset('assets/frontend/img/slider/2.jpg') }}" class="w-full h-full object-cover opacity-60">
        </div>
        <div class="relative z-10 max-w-4xl fade-in">
            <div class="ornament mb-8 filter invert brightness-200"></div>
            <h1 class="text-5xl md:text-8xl font-bold heading-font italic text-white mb-8 leading-tight">
                {{ __('frontend.timeless_elegance') }}<br>
                <span class="text-4xl md:text-6xl">{{ __('frontend.in_the_heart_of_history') }}</span>
            </h1>
            <div class="flex justify-center gap-8 mt-12">
                <a href="#rooms" class="px-10 py-4 bg-[var(--primary-color)] text-white font-medium hover:bg-[#F8F5F1] hover:text-[#2D241E] transition duration-500">
                    {{ __('frontend.explore_the_estate') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="py-24 px-6 bg-[#F8F5F1] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 opacity-5 pointer-events-none">
            <svg viewBox="0 0 100 100" fill="currentColor"><path d="M50 0L60 40L100 50L60 60L50 100L40 60L0 50L40 40Z"/></svg>
        </div>
        
        <div class="container mx-auto max-w-5xl text-center fade-in">
            <h4 class="text-xs font-bold uppercase tracking-[0.4em] text-[var(--primary-color)] mb-8">{{ __('frontend.our_legacy') }}</h4>
            <h2 class="text-4xl md:text-6xl font-bold heading-font italic mb-10 leading-tight">
                {{ __('frontend.a_tradition_of_excellence') }}
            </h2>
            <div class="w-24 h-[1px] bg-[var(--primary-color)] mx-auto mb-12"></div>
            <p class="text-xl md:text-2xl text-slate-600 leading-relaxed italic mb-12">
                {{ $branch->description ?? $hotel->description ?? __('frontend.home_description') }}
            </p>
            <a href="{{ route('about') }}" class="inline-block border-b border-[var(--primary-color)] pb-2 text-[var(--primary-color)] font-medium italic hover:text-[#2D241E] hover:border-[#2D241E] transition">
                {{ __('frontend.read_our_full_history') }}
            </a>
        </div>
    </section>

    <!-- Search Section -->
    <section class="py-12 px-6 bg-white shadow-sm relative z-20 -mt-12 max-w-6xl mx-auto border border-slate-100">
        <x-guest.search-bar :branches="$branches" />
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="py-32 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="text-center mb-24 fade-in">
                <h4 class="text-xs font-bold uppercase tracking-[0.4em] text-[var(--primary-color)] mb-8">{{ __('frontend.accommodation') }}</h4>
                <h2 class="text-4xl md:text-6xl font-bold heading-font italic">{{ __('frontend.private_sanctuaries') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-16">
                @foreach($rooms as $room)
                    <div class="group fade-in" style="transition-delay: {{ $loop->index * 0.2 }}s">
                        <div class="aspect-[4/5] overflow-hidden bg-slate-100 mb-8 shadow-lg">
                            <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/b.jpg') }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                        </div>
                        <h3 class="text-3xl font-bold heading-font italic mb-4 group-hover:text-[var(--primary-color)] transition">
                            <a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a>
                        </h3>
                        <div class="flex justify-between items-end border-t border-slate-100 pt-6">
                            <div>
                                <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">{{ __('frontend.from') }}</p>
                                <p class="text-2xl font-bold heading-font italic">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($room->variants->min('price') ?? 0, 2) }}</p>
                            </div>
                            <a href="{{ route('rooms.show', $room) }}" class="text-sm font-medium border-b border-transparent hover:border-[var(--primary-color)] transition">
                                {{ __('frontend.view_room') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section class="py-32 px-6 bg-[#F8F5F1]">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
                <div class="fade-in">
                    <h4 class="text-xs font-bold uppercase tracking-[0.4em] text-[var(--primary-color)] mb-8">{{ __('frontend.the_experience') }}</h4>
                    <h2 class="text-4xl md:text-6xl font-bold heading-font italic mb-10 leading-tight">{{ __('frontend.heritage_experience_title') }}</h2>
                    
                    <div class="space-y-12 mt-16">
                        <div class="flex gap-8">
                            <div class="flex-shrink-0 w-12 h-12 border border-[var(--primary-color)] rounded-full flex items-center justify-center text-[var(--primary-color)]">
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold heading-font italic mb-2">{{ __('frontend.royal_gardens') }}</h4>
                                <p class="text-slate-600 leading-relaxed">{{ __('frontend.royal_gardens_desc') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-8">
                            <div class="flex-shrink-0 w-12 h-12 border border-[var(--primary-color)] rounded-full flex items-center justify-center text-[var(--primary-color)]">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold heading-font italic mb-2">{{ __('frontend.historic_dining') }}</h4>
                                <p class="text-slate-600 leading-relaxed">{{ __('frontend.historic_dining_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative fade-in" style="transition-delay: 0.3s">
                    <div class="aspect-[4/5] bg-slate-200 shadow-2xl relative z-10 p-4 border border-white">
                        <img src="{{ asset('assets/frontend/img/about/3.jpg') }}" class="w-full h-full object-cover shadow-inner">
                    </div>
                    <div class="absolute -top-12 -right-12 w-48 h-48 border border-[var(--primary-color)]/20 z-0"></div>
                    <div class="absolute -bottom-12 -left-12 w-48 h-48 border border-[var(--primary-color)]/20 z-0"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dining Section -->
    <section class="py-32 px-6 bg-[#FDFBF7] border-y border-[var(--primary-color)]/10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in">
                <span class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.epicurean_legacy') }}</span>
                <h2 class="text-4xl md:text-5xl font-normal heading-font text-slate-900">{{ __('frontend.dining_title_heritage') }}</h2>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="fade-in order-2 lg:order-1">
                    <h3 class="text-3xl font-normal heading-font text-slate-900 mb-6 italic">{{ __('frontend.local_flavors_tradition') }}</h3>
                    <p class="font-serif text-lg text-slate-600 mb-8 leading-relaxed">
                        {{ __('frontend.heritage_dining_desc') }}
                    </p>
                    <div class="space-y-8 mb-12">
                        <div class="flex gap-6">
                            <img src="{{ asset('assets/frontend/img/restaurant/3.jpg') }}" class="w-24 h-24 object-cover ornate-border p-1 bg-white">
                            <div>
                                <h4 class="font-bold font-sans text-xs uppercase tracking-widest text-[var(--primary-color)] mb-2">{{ __('frontend.grand_hall') }}</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">{{ __('frontend.grand_hall_desc') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <img src="{{ asset('assets/frontend/img/restaurant/4.jpg') }}" class="w-24 h-24 object-cover ornate-border p-1 bg-white">
                            <div>
                                <h4 class="font-bold font-sans text-xs uppercase tracking-widest text-[var(--primary-color)] mb-2">{{ __('frontend.royal_tea_room') }}</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">{{ __('frontend.royal_tea_room_desc') }}</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ $branch ? route('branch.dining.index', $branch->slug) : route('dining.index') }}" class="inline-block px-12 py-5 bg-slate-900 text-[#FDFBF7] uppercase tracking-[0.2em] text-xs font-bold font-sans hover:bg-[var(--primary-color)] transition-all duration-500">
                        {{ __('frontend.view_dining_menu') }}
                    </a>
                </div>
                <div class="fade-in order-1 lg:order-2">
                    <div class="ornate-border p-3 bg-white shadow-2xl">
                        <img src="{{ asset('assets/frontend/img/restaurant/1.jpg') }}" alt="Dining" class="w-full h-[500px] object-cover sepia-[.2]">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial -->
    <section class="py-32 px-6 bg-white text-center italic">
        <div class="container mx-auto max-w-4xl fade-in">
            <i class="fa-solid fa-quote-left text-4xl text-[var(--primary-color)]/20 mb-12"></i>
            <h2 class="text-3xl md:text-5xl font-bold heading-font leading-relaxed mb-12 text-[#2D241E]">
                "{{ __('frontend.heritage_quote') }}"
            </h2>
            <div class="ornament mb-6"></div>
            <p class="text-sm uppercase tracking-[0.3em] font-bold text-slate-400">— {{ __('frontend.heritage_quote_author') }}</p>
        </div>
    </section>
@endsection
