@extends('guest-themes.boutique.layout')

@section('content')
    <!-- Minimalist Hero -->
    <div class="pt-32 pb-12 bg-white text-center px-6">
        <span class="text-[var(--primary-color)] font-bold tracking-wider uppercase text-sm mb-4 block">{{ __('frontend.our_story') }}</span>
        <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold heading-font text-slate-900 mb-6">{{ $siteName }}</h1>
    </div>

    <div class="container mx-auto px-6 max-w-6xl mb-24">
        <img src="{{ asset('assets/frontend/img/about/1.jpg') }}" class="w-full h-[50vh] object-cover rounded-4xl md:rounded-[4rem] shadow-2xl">
    </div>

    <!-- Content Blocks -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="mb-32 text-center fade-in-up">
                <h2 class="text-3xl md:text-5xl font-extrabold heading-font text-slate-900 mb-8">{{ __('frontend.our_legacy_boutique') }}</h2>
                <div class="prose prose-xl prose-slate max-w-4xl mx-auto text-center leading-relaxed font-light text-slate-500">
                    {{ $description ?: __('frontend.about_desc') }}
                </div>
            </div>

            <!-- Urban Vibes / Design -->
            <div class="grid grid-cols-12 gap-16 items-center mb-32">
                <div class="col-span-12 md:col-span-6 order-2 md:order-1">
                    <h3 class="text-3xl md:text-4xl font-extrabold heading-font text-slate-900 mb-6">{{ __('frontend.design_philosophy') }}</h3>
                    <p class="text-slate-600 text-lg mb-6 leading-relaxed">
                        Our aesthetic marries contemporary minimalism with warm, organic textures. We've created spaces that feel both highly curated and effortlessly comfortable.
                    </p>
                    <ul class="space-y-4 text-slate-600 font-medium">
                        <li class="flex items-center gap-4"><div class="w-2 h-2 rounded-full bg-[var(--primary-color)]"></div> Local art integration</li>
                        <li class="flex items-center gap-4"><div class="w-2 h-2 rounded-full bg-[var(--primary-color)]"></div> Sustainable materials</li>
                        <li class="flex items-center gap-4"><div class="w-2 h-2 rounded-full bg-[var(--primary-color)]"></div> Smart room technology</li>
                    </ul>
                </div>
                <div class="col-span-12 md:col-span-6 order-1 md:order-2">
                    <img src="{{ asset('assets/frontend/img/about/2.jpg') }}" class="w-full h-80 object-cover rounded-3xl transform md:translate-x-8 md:-translate-y-8 shadow-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Grid -->
    <section class="py-16 bg-slate-50 rounded-[4rem] mx-6 mb-24">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-12">
                <div class="text-center sm:text-left">
                    <div class="text-6xl font-extrabold heading-font text-slate-900 mb-2">{{ $yearsOfExp }}</div>
                    <div class="text-sm font-bold uppercase tracking-widest text-[var(--primary-color)]">{{ __('frontend.years_heritage') }}</div>
                </div>
                <div class="text-center sm:text-left">
                    <div class="text-6xl font-extrabold heading-font text-slate-900 mb-2">{{ $roomCount }}</div>
                    <div class="text-sm font-bold uppercase tracking-widest text-[var(--primary-color)]">{{ __('frontend.signature_rooms') }}</div>
                </div>
                <div class="text-center sm:text-left">
                    <div class="text-6xl font-extrabold heading-font text-slate-900 mb-2">98%</div>
                    <div class="text-sm font-bold uppercase tracking-widest text-[var(--primary-color)]">{{ __('frontend.guest_satisfaction') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Highlights -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="text-center mb-16 fade-in-up">
                <span class="text-[var(--primary-color)] font-bold tracking-widest uppercase text-xs mb-4 block">{{ __('frontend.meet_the_team') }}</span>
                <h2 class="text-4xl font-extrabold heading-font text-slate-900">{{ __('frontend.creative_minds') }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="fade-in-up">
                    <img src="{{ asset('assets/frontend/img/team/1.jpg') }}" class="w-full h-80 object-cover rounded-3xl mb-6 shadow-lg grayscale hover:grayscale-0 transition-all duration-500">
                    <h4 class="text-xl font-bold text-slate-900">Julian Voss</h4>
                    <p class="text-slate-500 text-sm uppercase tracking-widest font-bold">{{ __('frontend.lead_designer') }}</p>
                </div>
                <div class="fade-in-up" style="transition-delay: 0.1s">
                    <img src="{{ asset('assets/frontend/img/team/2.jpg') }}" class="w-full h-80 object-cover rounded-3xl mb-6 shadow-lg grayscale hover:grayscale-0 transition-all duration-500">
                    <h4 class="text-xl font-bold text-slate-900">Elena Moretti</h4>
                    <p class="text-slate-500 text-sm uppercase tracking-widest font-bold">{{ __('frontend.guest_experience') }}</p>
                </div>
                <div class="fade-in-up" style="transition-delay: 0.2s">
                    <img src="{{ asset('assets/frontend/img/team/3.jpg') }}" class="w-full h-80 object-cover rounded-3xl mb-6 shadow-lg grayscale hover:grayscale-0 transition-all duration-500">
                    <h4 class="text-xl font-bold text-slate-900">Marcus Thorne</h4>
                    <p class="text-slate-500 text-sm uppercase tracking-widest font-bold">{{ __('frontend.executive_chef') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 bg-slate-900 text-center rounded-t-[4rem]">
        <div class="container mx-auto px-6 max-w-3xl">
            <h2 class="text-4xl md:text-5xl font-extrabold heading-font text-white mb-8">{{ __('frontend.experience_it_yourself') }}</h2>
            <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="btn-blob inline-block px-12 py-5 bg-[var(--primary-color)] text-white text-lg font-bold rounded-full">
                {{ __('frontend.book_now') }}
            </a>
        </div>
    </section>
@endsection
