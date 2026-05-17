@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Elegant Header -->
    <section class="relative pt-48 pb-32 px-6 bg-[#FDFBF7] text-center border-b border-[var(--primary-color)]/10">
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('{{ asset('assets/frontend/img/pattern.png') }}')"></div>
        <div class="container mx-auto max-w-4xl relative z-10 fade-in">
            <div class="ornament mb-8 mx-auto opacity-30"></div>
            <h1 class="text-6xl md:text-8xl font-normal heading-font italic text-slate-900 mb-8 leading-tight">
                {{ __('frontend.epicurean_legacy') }}
            </h1>
            <p class="font-serif text-xl text-slate-600 italic leading-relaxed">
                {{ __('frontend.heritage_dining_desc') }}
            </p>
        </div>
    </section>

    <section class="py-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="space-y-32">
                @forelse($restaurants as $restaurant)
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center fade-in">
                        <div class="lg:col-span-6 {{ $loop->even ? 'lg:order-2' : '' }}">
                            <div class="ornate-border p-3 bg-white shadow-2xl relative">
                                <img src="{{ $restaurant->image ? asset('storage/'.$restaurant->image) : asset('assets/frontend/img/restaurant/'.(($loop->index % 4) + 1).'.jpg') }}" 
                                     class="w-full h-[600px] object-cover sepia-[0.1]">
                                <div class="absolute inset-4 border border-white/30 pointer-events-none"></div>
                            </div>
                        </div>
                        <div class="lg:col-span-6 {{ $loop->even ? 'lg:order-1' : '' }}">
                            <div class="max-w-xl {{ $loop->even ? 'ml-auto text-right' : '' }}">
                                <span class="text-[var(--primary-color)] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-6">{{ $restaurant->type }}</span>
                                <h2 class="text-5xl md:text-6xl font-normal heading-font text-slate-900 mb-8 italic leading-tight">{{ $restaurant->name }}</h2>
                                <p class="font-serif text-lg text-slate-500 leading-relaxed italic mb-10">
                                    {{ $restaurant->description ?? __('frontend.heritage_dining_desc') }}
                                </p>
                                
                                <div class="w-16 h-[1px] bg-[var(--primary-color)] mb-10 {{ $loop->even ? 'ml-auto' : '' }}"></div>
                                
                                <div class="flex {{ $loop->even ? 'justify-end' : '' }} gap-8">
                                    <a href="{{ $branch ? route('branch.dining.show', [$branch->slug, $restaurant->slug]) : route('dining.show', $restaurant->slug) }}" 
                                       class="inline-block px-12 py-5 bg-slate-900 text-[#FDFBF7] uppercase tracking-[0.2em] text-xs font-bold font-sans hover:bg-[var(--primary-color)] transition-all duration-500">
                                        {{ __('frontend.view_menu') }}
                                    </a>
                                    <a href="#" class="inline-block px-12 py-5 border border-slate-200 text-slate-900 uppercase tracking-[0.2em] text-xs font-bold font-sans hover:bg-slate-50 transition-all duration-500">
                                        {{ __('frontend.book_table') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-24 italic">
                        <div class="ornament mb-8 mx-auto opacity-20"></div>
                        <h3 class="text-3xl font-normal heading-font text-slate-300 italic">Historical Dining Awaits...</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
