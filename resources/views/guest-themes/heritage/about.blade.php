@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Inner Hero -->
    <div class="pt-40 pb-20 bg-slate-900 text-[#FDFBF7] text-center px-6 relative border-b-[12px] border-[var(--primary-color)] overflow-hidden">
        <img src="{{ asset('assets/frontend/img/slider/4.jpg') }}" class="absolute inset-0 w-full h-full object-cover z-0 opacity-40 mix-blend-luminosity sepia-[.3]">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent z-10"></div>
        
        <div class="relative z-20">
            <span class="text-[#D4AF37] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.our_legacy') }}</span>
            <h1 class="text-5xl md:text-7xl font-normal heading-font mb-6" style="text-shadow: 2px 4px 10px rgba(0,0,0,0.5);">{{ $siteName }}</h1>
            <div class="gold-divider w-32 mx-auto"></div>
        </div>
    </div>

    <!-- Heritage Narrative -->
    <section class="py-24 bg-[#FDFBF7]">
        <div class="container mx-auto px-6 max-w-4xl text-center">
            <div class="fade-in">
                <i class="fa-light fa-scroll-old text-4xl text-[var(--primary-color)] mb-8 block"></i>
                <h2 class="text-4xl font-normal heading-font text-slate-900 mb-8">{{ __('frontend.century_of_elegance') }}</h2>
                <div class="font-serif text-xl text-slate-600 leading-relaxed italic">
                    "{{ $description ?: __('frontend.heritage_narrative_default') }}"
                </div>
            </div>
        </div>
    </section>

    <!-- Intro Section -->
    <!-- Heritage Stats -->
    <section class="py-24 bg-[#FDFBF7] border-y border-[var(--primary-color)]/10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
                <div class="fade-in">
                    <div class="text-xs uppercase tracking-widest font-sans font-bold text-slate-500 mb-4">{{ __('frontend.est') }}</div>
                    <div class="text-4xl md:text-5xl font-normal heading-font text-[var(--primary-color)]">1924</div>
                </div>
                <div class="fade-in" style="transition-delay: 0.1s">
                    <div class="text-xs uppercase tracking-widest font-sans font-bold text-slate-500 mb-4">{{ __('frontend.total_chambers') }}</div>
                    <div class="text-4xl md:text-5xl font-normal heading-font text-[var(--primary-color)]">{{ $roomCount }}</div>
                </div>
                <div class="fade-in" style="transition-delay: 0.2s">
                    <div class="text-xs uppercase tracking-widest font-sans font-bold text-slate-500 mb-4">{{ __('frontend.noble_awards') }}</div>
                    <div class="text-4xl md:text-5xl font-normal heading-font text-[var(--primary-color)]">{{ $awardsCount }}</div>
                </div>
                <div class="fade-in" style="transition-delay: 0.3s">
                    <div class="text-xs uppercase tracking-widest font-sans font-bold text-slate-500 mb-4">{{ __('frontend.years_of_service') }}</div>
                    <div class="text-4xl md:text-5xl font-normal heading-font text-[var(--primary-color)]">100+</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Split Section -->
    <section class="py-24 bg-[var(--primary-color)] text-[#FDFBF7] relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <div class="container mx-auto px-6 max-w-7xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="fade-in order-2 lg:order-1">
                    <span class="text-[#D4AF37] tracking-[0.2em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.our_vision') }}</span>
                    <h2 class="text-4xl md:text-5xl font-normal heading-font mb-8">
                        {{ __('frontend.redefining_luxury') }}
                    </h2>
                    <p class="text-slate-300 mb-8 leading-relaxed font-serif text-lg">
                        Our recent restoration project painstakingly preserved original architectural details, from the sweeping staircases to the ornate moldings, while seamlessly integrating contemporary comforts. The result is an atmosphere of unmatched authenticity and grace.
                    </p>
                    <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="inline-block px-10 py-4 border border-[#FDFBF7] text-[#FDFBF7] hover:bg-[#FDFBF7] hover:text-[var(--primary-color)] uppercase tracking-widest text-xs font-bold font-sans transition-colors duration-500">
                        {{ __('frontend.view_rooms') }}
                    </a>
                </div>
                <div class="fade-in order-1 lg:order-2">
                    <div class="ornate-border p-2 bg-white">
                        <img src="{{ asset('assets/frontend/img/about/2.jpg') }}" alt="Restoration" class="w-full h-[500px] object-cover sepia-[.4] filter">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Vintage Gallery -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in">
                <span class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.visual_chronicle') }}</span>
                <h2 class="text-4xl font-normal heading-font text-slate-900">{{ __('frontend.vintage_gallery') }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="ornate-border p-1 fade-in">
                    <img src="{{ asset('assets/frontend/img/about/1.jpg') }}" class="w-full h-64 object-cover sepia-[.5]">
                </div>
                <div class="ornate-border p-1 fade-in" style="transition-delay: 0.1s">
                    <img src="{{ asset('assets/frontend/img/slider/1.jpg') }}" class="w-full h-64 object-cover sepia-[.5]">
                </div>
                <div class="ornate-border p-1 fade-in" style="transition-delay: 0.2s">
                    <img src="{{ asset('assets/frontend/img/slider/2.jpg') }}" class="w-full h-64 object-cover sepia-[.5]">
                </div>
                <div class="ornate-border p-1 fade-in" style="transition-delay: 0.3s">
                    <img src="{{ asset('assets/frontend/img/rooms/01.jpg') }}" class="w-full h-64 object-cover sepia-[.5]">
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 bg-slate-900 text-center relative">
        <div class="container mx-auto px-6 max-w-3xl relative z-10">
            <h2 class="text-4xl font-normal heading-font text-[#FDFBF7] mb-8">{{ __('frontend.experience_it_yourself') }}</h2>
            <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="inline-block px-12 py-5 bg-[var(--primary-color)] text-[#FDFBF7] uppercase tracking-[0.2em] text-sm font-bold font-sans hover:bg-[#D4AF37] transition-all duration-500">
                {{ __('frontend.book_now') }}
            </a>
        </div>
    </section>
@endsection
