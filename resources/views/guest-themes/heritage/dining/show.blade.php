@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Classic Restaurant Hero -->
    <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center text-center px-6 overflow-hidden">
        <div class="absolute inset-0 bg-black">
            <img src="{{ $restaurant->image ? asset('storage/'.$restaurant->image) : asset('assets/frontend/img/restaurant/1.jpg') }}" 
                 class="w-full h-full object-cover opacity-50 sepia-[.3]">
        </div>
        <div class="relative z-10 max-w-4xl fade-in">
            <div class="ornament mb-8 mx-auto filter invert brightness-200 opacity-50"></div>
            <h1 class="text-5xl md:text-8xl font-bold heading-font italic text-white mb-6">{{ $restaurant->name }}</h1>
            <div class="w-24 h-[1px] bg-[var(--primary-color)] mx-auto mb-8"></div>
            <p class="text-xl md:text-2xl text-slate-200 italic leading-relaxed font-serif">
                {{ $restaurant->description ?? __('frontend.heritage_dining_desc') }}
            </p>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-24 bg-[#F8F5F1]" x-data="{ activeCategory: '{{ $restaurant->categories->first()->id ?? '' }}' }">
        <div class="container mx-auto px-6 max-w-5xl">
            <!-- Ornate Category Navigation -->
            <div class="flex flex-wrap justify-center gap-12 mb-24 border-b border-slate-200 pb-12">
                @foreach($restaurant->categories as $category)
                    <button @click="activeCategory = '{{ $category->id }}'" 
                            class="relative text-sm font-bold uppercase tracking-[0.3em] font-sans transition-all italic"
                            :class="activeCategory == '{{ $category->id }}' ? 'text-[var(--primary-color)]' : 'text-slate-400 hover:text-slate-600'">
                        {{ $category->name }}
                        <div x-show="activeCategory == '{{ $category->id }}'" class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-8 h-[1px] bg-[var(--primary-color)]"></div>
                    </button>
                @endforeach
            </div>

            <!-- Menu Content -->
            @foreach($restaurant->categories as $category)
                <div x-show="activeCategory == '{{ $category->id }}'" 
                     x-transition:enter="transition ease-in duration-500"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="space-y-20">
                    
                    <div class="text-center mb-16">
                        <div class="ornament mb-6 mx-auto opacity-20 scale-75"></div>
                        <h2 class="text-4xl md:text-5xl font-bold heading-font italic text-[#2D241E]">{{ $category->name }}</h2>
                        <p class="font-serif italic text-slate-500 mt-4">{{ $category->description }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-16">
                        @foreach($category->menuItems as $item)
                            <div class="group text-center">
                                <h4 class="text-2xl font-bold heading-font italic text-slate-800 mb-3">{{ $item->name }}</h4>
                                <div class="flex items-center justify-center gap-4 mb-4">
                                    <div class="w-12 h-[1px] bg-slate-200"></div>
                                    <span class="text-xl font-bold heading-font italic text-[var(--primary-color)]">
                                        {{ branch_or_hotel('currency', 'USD') }} {{ number_format($item->price, 2) }}
                                    </span>
                                    <div class="w-12 h-[1px] bg-slate-200"></div>
                                </div>
                                <p class="font-serif italic text-slate-500 leading-relaxed max-w-2xl mx-auto mb-6">{{ $item->description }}</p>
                                @if($item->ingredients->count() > 0)
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-300">
                                        {{ $item->ingredients->pluck('name')->implode(' — ') }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if($restaurant->categories->count() == 0)
                <div class="text-center py-24 italic border border-slate-200 rounded-sm">
                    <div class="ornament mb-8 mx-auto opacity-10"></div>
                    <p class="text-2xl text-slate-300 font-serif">Historical recipes are being prepared...</p>
                </div>
            @endif

            <!-- Reservations Footer -->
            <div class="mt-32 text-center fade-in">
                <div class="ornate-border inline-block p-12 bg-white shadow-2xl">
                    <h4 class="text-xs font-bold uppercase tracking-[0.4em] text-[var(--primary-color)] mb-6">{{ __('frontend.reservations') }}</h4>
                    <h3 class="text-3xl font-bold heading-font italic mb-8">Join us for a timeless dinner.</h3>
                    <a href="#" class="inline-block px-12 py-5 bg-slate-900 text-[#FDFBF7] uppercase tracking-[0.2em] text-xs font-bold font-sans hover:bg-[var(--primary-color)] transition-all duration-500">
                        {{ __('frontend.book_table') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
