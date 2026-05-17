@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Inner Hero -->
    <x-guest.hero 
        :title="__('frontend.culinary_experience')" 
        :subtitle="__('frontend.dining_description')"
        :background="asset('assets/frontend/img/restaurant/1.jpg')"
        :overlay="7" />

    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in-up">
                <div class="text-[var(--primary-color)] tracking-[0.2em] uppercase text-sm font-bold mb-4">{{ __('frontend.our_restaurants') }}</div>
                <h2 class="text-4xl md:text-5xl font-bold heading-font text-slate-900">{{ __('frontend.restaurants_list') }}</h2>
            </div>

            <div class="space-y-24">
                @forelse($restaurants as $restaurant)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center fade-in-up">
                        <div class="{{ $loop->even ? 'lg:order-2' : '' }}">
                            <div class="relative group overflow-hidden shadow-2xl rounded-sm">
                                <img src="{{ $restaurant->image ? asset('storage/'.$restaurant->image) : asset('assets/frontend/img/restaurant/'.(($loop->index % 4) + 1).'.jpg') }}" 
                                     alt="{{ $restaurant->name }}" 
                                     class="w-full h-[500px] object-cover transition-transform duration-1000 group-hover:scale-110">
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors"></div>
                            </div>
                        </div>
                        <div class="{{ $loop->even ? 'lg:order-1' : '' }}">
                            <div class="max-w-xl {{ $loop->even ? 'ml-auto' : '' }}">
                                <span class="text-[var(--primary-color)] font-bold uppercase tracking-widest text-xs mb-4 block">{{ $restaurant->type }}</span>
                                <h3 class="text-3xl md:text-4xl font-bold heading-font text-slate-900 mb-6">{{ $restaurant->name }}</h3>
                                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                                    {{ $restaurant->description ?? __('frontend.dining_description') }}
                                </p>
                                
                                <div class="grid grid-cols-2 gap-8 mb-10 pb-10 border-b border-slate-100">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">{{ __('frontend.cuisine_type') }}</h4>
                                        <p class="font-bold text-slate-900">{{ $restaurant->type }}</p>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">{{ __('frontend.opening_hours') }}</h4>
                                        <p class="font-bold text-slate-900">07:00 AM - 11:00 PM</p>
                                    </div>
                                </div>

                                <div class="flex gap-4">
                                    <a href="{{ $branch ? route('branch.dining.show', [$branch->slug, $restaurant->slug]) : route('dining.show', $restaurant->slug) }}" 
                                       class="px-8 py-4 bg-slate-900 text-white uppercase tracking-widest text-xs font-bold hover:bg-[var(--primary-color)] transition-colors">
                                        {{ __('frontend.view_menu') }}
                                    </a>
                                    <a href="#" class="px-8 py-4 border border-slate-200 text-slate-900 uppercase tracking-widest text-xs font-bold hover:bg-slate-50 transition-colors">
                                        {{ __('frontend.book_table') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-24">
                        <i class="fa-solid fa-utensils text-5xl text-slate-200 mb-6"></i>
                        <h3 class="text-2xl font-bold text-slate-400">Coming Soon</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
