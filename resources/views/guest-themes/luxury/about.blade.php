@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Inner Hero -->
    <x-guest.hero 
        :title="__('frontend.about_us')" 
        :subtitle="__('frontend.our_story')"
        :background="asset('assets/frontend/img/slider/4.jpg')"
        :overlay="6" />

    <!-- Intro Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-5xl text-center">
            <div class="fade-in-up">
                <i class="fa-solid fa-crown text-4xl text-[var(--primary-color)] mb-8"></i>
                <h2 class="text-4xl md:text-5xl font-bold heading-font text-slate-900 mb-8">{{ $siteName }}</h2>
                <p class="text-xl text-slate-600 leading-relaxed font-light">
                    {{ $branch->description ?? $hotel->description ?? __('frontend.about_desc') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 border-y border-slate-100">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
                <div class="fade-in-up">
                    <div class="text-4xl md:text-5xl font-bold heading-font text-[var(--primary-color)] mb-2">{{ $yearsOfExp }}+</div>
                    <div class="text-xs uppercase tracking-widest text-slate-500 font-bold">{{ __('frontend.years_of_experience') }}</div>
                </div>
                <div class="fade-in-up" style="transition-delay: 0.1s">
                    <div class="text-4xl md:text-5xl font-bold heading-font text-[var(--primary-color)] mb-2">{{ $roomCount }}</div>
                    <div class="text-xs uppercase tracking-widest text-slate-500 font-bold">{{ __('frontend.luxurious_rooms') }}</div>
                </div>
                <div class="fade-in-up" style="transition-delay: 0.2s">
                    <div class="text-4xl md:text-5xl font-bold heading-font text-[var(--primary-color)] mb-2">{{ $staffCount }}</div>
                    <div class="text-xs uppercase tracking-widest text-slate-500 font-bold">{{ __('frontend.dedicated_staff') }}</div>
                </div>
                <div class="fade-in-up" style="transition-delay: 0.3s">
                    <div class="text-4xl md:text-5xl font-bold heading-font text-[var(--primary-color)] mb-2">4.9/5</div>
                    <div class="text-xs uppercase tracking-widest text-slate-500 font-bold">{{ __('frontend.guest_rating') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awards Section -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in-up">
                <h2 class="text-3xl md:text-4xl font-bold heading-font text-slate-900 mb-4">{{ __('frontend.our_awards') }}</h2>
                <div class="w-20 h-0.5 bg-[var(--primary-color)] mx-auto"></div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 items-center opacity-60">
                <div class="text-center fade-in-up">
                    <i class="fa-solid fa-award text-5xl mb-4"></i>
                    <p class="text-xs font-bold uppercase tracking-widest">Travelers Choice 2024</p>
                </div>
                <div class="text-center fade-in-up" style="transition-delay: 0.1s">
                    <i class="fa-solid fa-medal text-5xl mb-4"></i>
                    <p class="text-xs font-bold uppercase tracking-widest">Best Resort Design</p>
                </div>
                <div class="text-center fade-in-up" style="transition-delay: 0.2s">
                    <i class="fa-solid fa-star-half-stroke text-5xl mb-4"></i>
                    <p class="text-xs font-bold uppercase tracking-widest">Five Star Service</p>
                </div>
                <div class="text-center fade-in-up" style="transition-delay: 0.3s">
                    <i class="fa-solid fa-hotel text-5xl mb-4"></i>
                    <p class="text-xs font-bold uppercase tracking-widest">Luxury Hotel Award</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 bg-[var(--primary-color)] text-white text-center">
        <div class="container mx-auto px-6 max-w-3xl fade-in-up">
            <h2 class="text-4xl font-bold heading-font mb-6">{{ __('frontend.experience_it_yourself') }}</h2>
            <p class="text-xl mb-8 opacity-90">{{ __('frontend.cta_desc') }}</p>
            <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="inline-block px-10 py-4 bg-white text-[var(--primary-color)] uppercase tracking-widest text-sm font-bold hover:bg-slate-900 hover:text-white transition-all duration-300">
                {{ __('frontend.book_now') }}
            </a>
        </div>
    </section>
@endsection
