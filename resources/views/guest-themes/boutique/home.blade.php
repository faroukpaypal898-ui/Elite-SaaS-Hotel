@extends('guest-themes.boutique.layout')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-screen pt-32 pb-20 px-6 flex items-center overflow-hidden">
        <div class="container mx-auto max-w-7xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <h1 class="text-7xl md:text-9xl font-bold heading-font tracking-tighter leading-[0.8] mb-8 uppercase">
                        {{ __('frontend.urban') }}<br>
                        <span class="text-outline">{{ __('frontend.luxury') }}</span><br>
                        {{ __('frontend.redefined') }}
                    </h1>
                    <p class="text-xl md:text-2xl text-slate-500 max-w-xl mb-12 font-medium">
                        {{ __('frontend.boutique_home_subtitle') }}
                    </p>
                    <div class="flex flex-wrap gap-6">
                        <a href="#rooms" class="px-10 py-5 bg-slate-900 text-white font-bold uppercase tracking-widest text-xs hover:bg-[var(--primary-color)] transition-all transform hover:-translate-y-1">
                            {{ __('frontend.explore_rooms') }}
                        </a>
                        <a href="{{ route('about') }}" class="px-10 py-5 border-2 border-slate-900 text-slate-900 font-bold uppercase tracking-widest text-xs hover:bg-slate-900 hover:text-white transition-all transform hover:-translate-y-1">
                            {{ __('frontend.our_story') }}
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative mt-20 lg:mt-0">
                    <div class="aspect-[4/5] bg-slate-200 overflow-hidden shadow-2xl relative z-10">
                        <img src="{{ asset('assets/frontend/img/slider/4.jpg') }}" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -top-12 -right-12 w-48 h-48 bg-[var(--primary-color)] rounded-full z-0 flex items-center justify-center animate-pulse">
                        <span class="text-white font-bold text-xs uppercase tracking-widest text-center">{{ __('frontend.best_price') }}<br>{{ __('frontend.guaranteed') }}</span>
                    </div>
                    <div class="absolute -bottom-20 -left-20 text-9xl font-bold text-slate-100 heading-font z-0 pointer-events-none select-none">
                        BOUTIQUE
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Marquee -->
    <div class="bg-slate-900 text-white py-6 border-y border-slate-800">
        <div class="marquee">
            <div class="marquee-content">
                @for($i=0; $i<10; $i++)
                    <div class="flex items-center gap-8 mx-12">
                        <span class="text-2xl font-bold heading-font uppercase tracking-widest">{{ $siteName }}</span>
                        <i class="fa-solid fa-circle text-[var(--primary-color)] text-[8px]"></i>
                        <span class="text-2xl font-bold heading-font uppercase tracking-widest opacity-50">{{ __('frontend.urban_escape') }}</span>
                        <i class="fa-solid fa-circle text-[var(--primary-color)] text-[8px]"></i>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <section class="py-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <x-guest.search-bar :branches="$branches" />
        </div>
    </section>

    <!-- Asymmetric Feature -->
    <section class="py-24 px-6 overflow-hidden">
        <div class="container mx-auto max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-20 items-center">
                <div class="w-full lg:w-1/2 relative fade-in-up">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-8 aspect-square bg-slate-100 overflow-hidden">
                            <img src="{{ asset('assets/frontend/img/about/2.jpg') }}" class="w-full h-full object-cover">
                        </div>
                        <div class="col-span-4 aspect-square bg-slate-900 flex items-center justify-center text-center p-4">
                            <p class="text-white text-xs font-bold uppercase tracking-widest">{{ __('frontend.boutique_experience') }}</p>
                        </div>
                        <div class="col-span-4 aspect-square bg-[var(--primary-color)]"></div>
                        <div class="col-span-8 aspect-[16/9] bg-slate-200 overflow-hidden mt-4">
                            <img src="{{ asset('assets/frontend/img/about/1.jpg') }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 fade-in-up" style="transition-delay: 0.2s">
                    <h4 class="text-[var(--primary-color)] font-bold uppercase tracking-[0.3em] text-xs mb-6">{{ __('frontend.the_concept') }}</h4>
                    <h2 class="text-5xl md:text-6xl font-bold heading-font tracking-tighter mb-8 leading-tight uppercase">
                        {{ __('frontend.boutique_title') }}
                    </h2>
                    <p class="text-lg text-slate-500 leading-relaxed mb-10 font-medium">
                        {{ $branch->description ?? $hotel->description ?? __('frontend.home_description') }}
                    </p>
                    <a href="{{ route('about') }}" class="group flex items-center gap-4 text-xs font-bold uppercase tracking-widest">
                        <span class="w-12 h-[2px] bg-slate-900 group-hover:w-20 transition-all"></span>
                        {{ __('frontend.explore_our_story') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="py-24 px-6 bg-slate-50">
        <div class="container mx-auto max-w-7xl">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="fade-in-up">
                    <h4 class="text-[var(--primary-color)] font-bold uppercase tracking-[0.3em] text-xs mb-6">{{ __('frontend.stay') }}</h4>
                    <h2 class="text-5xl md:text-6xl font-bold heading-font tracking-tighter uppercase">{{ __('frontend.rooms_suites') }}</h2>
                </div>
                <div class="fade-in-up">
                    <a href="{{ route('rooms.index') }}" class="px-8 py-4 bg-white text-slate-900 border border-slate-200 font-bold uppercase tracking-widest text-xs hover:bg-slate-900 hover:text-white transition-all">
                        {{ __('frontend.view_all_rooms') }}
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                @foreach($rooms->take(4) as $room)
                    <div class="group relative overflow-hidden fade-in-up" style="transition-delay: {{ $loop->index * 0.1 }}s">
                        <div class="aspect-[16/9] overflow-hidden bg-slate-200">
                            <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        </div>
                        <div class="flex justify-between items-start pt-6">
                            <div>
                                <h3 class="text-2xl font-bold heading-font tracking-tight uppercase group-hover:text-[var(--primary-color)] transition-colors">
                                    <a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a>
                                </h3>
                                <div class="flex items-center gap-4 mt-2 text-xs font-bold text-slate-400 uppercase tracking-widest">
                                    <span>{{ $room->variants->max('capacity_adults') }} {{ __('frontend.guests') }}</span>
                                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                    <span>{{ $room->size }} SQM</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('frontend.starting_from') }}</p>
                                <p class="text-xl font-bold heading-font">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($room->variants->min('price') ?? 0, 2) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Dining Section -->
    <section class="py-24 px-6 bg-white overflow-hidden">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-20 items-center">
                <div class="lg:col-span-7 fade-in-up">
                    <h4 class="text-[var(--primary-color)] font-bold uppercase tracking-[0.3em] text-xs mb-6">{{ __('frontend.culinary_hub') }}</h4>
                    <h2 class="text-5xl md:text-8xl font-bold heading-font tracking-tighter mb-8 leading-none uppercase">
                        {{ __('frontend.artisanal') }}<br>
                        <span class="text-outline">{{ __('frontend.dining') }}</span>
                    </h2>
                    <p class="text-lg text-slate-500 leading-relaxed mb-10 max-w-xl font-medium">
                        {{ __('frontend.boutique_dining_desc') }}
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                        <div class="flex flex-col gap-4">
                            <span class="w-10 h-10 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xs">01</span>
                            <h4 class="font-bold text-lg uppercase tracking-tight">{{ __('frontend.signature_kitchen') }}</h4>
                            <p class="text-sm text-slate-400 leading-relaxed">{{ __('frontend.signature_kitchen_desc_short') }}</p>
                        </div>
                        <div class="flex flex-col gap-4">
                            <span class="w-10 h-10 rounded-full bg-[var(--primary-color)] text-white flex items-center justify-center font-bold text-xs">02</span>
                            <h4 class="font-bold text-lg uppercase tracking-tight">{{ __('frontend.rooftop_lounge') }}</h4>
                            <p class="text-sm text-slate-400 leading-relaxed">{{ __('frontend.rooftop_lounge_desc_short') }}</p>
                        </div>
                    </div>
                    <a href="{{ $branch ? route('branch.dining.index', $branch->slug) : route('dining.index') }}" class="group flex items-center gap-4 text-xs font-bold uppercase tracking-widest">
                        <span class="w-12 h-[2px] bg-slate-900 group-hover:w-20 transition-all"></span>
                        {{ __('frontend.discover_the_menu') }}
                    </a>
                </div>
                <div class="lg:col-span-5 relative fade-in-up" style="transition-delay: 0.2s">
                    <div class="aspect-[3/4] bg-slate-100 overflow-hidden relative">
                        <img src="{{ asset('assets/frontend/img/restaurant/2.jpg') }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 border-[20px] border-white/20"></div>
                    </div>
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-white shadow-2xl p-6 flex flex-col justify-center">
                        <span class="text-3xl font-bold heading-font text-[var(--primary-color)]">98%</span>
                        <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-2">Guest Satisfaction in Culinary Experience</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="text-center mb-20 fade-in-up">
                <h4 class="text-[var(--primary-color)] font-bold uppercase tracking-[0.3em] text-xs mb-6">{{ __('frontend.exclusive') }}</h4>
                <h2 class="text-5xl md:text-6xl font-bold heading-font tracking-tighter uppercase">{{ __('frontend.amenities') }}</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-1">
                @php
                    $services = [
                        ['icon' => 'fa-wifi', 'title' => 'High Speed Fiber'],
                        ['icon' => 'fa-utensils', 'title' => 'Artisanal Dining'],
                        ['icon' => 'fa-spa', 'title' => 'Wellness Studio'],
                        ['icon' => 'fa-martini-glass-citrus', 'title' => 'Rooftop Bar'],
                        ['icon' => 'fa-car', 'title' => 'Private Valet'],
                        ['icon' => 'fa-dumbbell', 'title' => '24/7 Fitness'],
                        ['icon' => 'fa-concierge-bell', 'title' => 'Elite Service'],
                        ['icon' => 'fa-briefcase', 'title' => 'Creative Hub'],
                    ];
                @endphp
                @foreach($services as $service)
                    <div class="aspect-square bg-slate-50 flex flex-col items-center justify-center p-8 hover:bg-slate-900 hover:text-white transition-all group fade-in-up">
                        <i class="fa-solid {{ $service['icon'] }} text-3xl mb-6 text-[var(--primary-color)]"></i>
                        <h4 class="text-xs font-bold uppercase tracking-widest text-center">{{ $service['title'] }}</h4>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-32 px-6 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-[var(--primary-color)]/10 transform skew-x-12 translate-x-20"></div>
        <div class="container mx-auto max-w-5xl text-center relative z-10 fade-in-up">
            <h2 class="text-5xl md:text-8xl font-bold heading-font tracking-tighter mb-12 leading-none uppercase">
                {{ __('frontend.ready_for_the') }}<br>
                <span class="text-[var(--primary-color)]">{{ __('frontend.experience') }}?</span>
            </h2>
            <a href="{{ route('rooms.index') }}" class="inline-block px-12 py-6 bg-white text-slate-900 font-bold uppercase tracking-[0.2em] text-sm hover:bg-[var(--primary-color)] hover:text-white transition-all transform hover:scale-105">
                {{ __('frontend.book_your_stay_now') }}
            </a>
        </div>
    </section>
@endsection
