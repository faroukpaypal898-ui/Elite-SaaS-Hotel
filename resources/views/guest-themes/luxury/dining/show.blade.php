@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Restaurant Hero -->
    <section class="relative h-[70vh] min-h-[500px] flex items-end pb-24 px-6 overflow-hidden">
        <div class="absolute inset-0 bg-slate-900">
            <img src="{{ $restaurant->image ? asset('storage/'.$restaurant->image) : asset('assets/frontend/img/restaurant/1.jpg') }}" 
                 class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
        </div>
        <div class="container mx-auto max-w-7xl relative z-10 fade-in-up">
            <span class="text-[var(--primary-color)] font-bold uppercase tracking-widest text-sm mb-4 block">{{ $restaurant->type }}</span>
            <h1 class="text-5xl md:text-7xl font-bold heading-font text-white mb-6">{{ $restaurant->name }}</h1>
            <p class="text-slate-300 text-lg max-w-2xl leading-relaxed">
                {{ $restaurant->description ?? __('frontend.dining_description') }}
            </p>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-24 bg-[#FBF9F6]" x-data="{ activeCategory: '{{ $restaurant->categories->first()->id ?? '' }}' }">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-16">
                <!-- Sidebar Categories -->
                <div class="lg:col-span-1">
                    <div class="sticky top-32">
                        <h4 class="text-xs font-bold uppercase tracking-[0.3em] text-slate-400 mb-8">{{ __('frontend.the_menu') }}</h4>
                        <div class="space-y-4">
                            @foreach($restaurant->categories as $category)
                                <button @click="activeCategory = '{{ $category->id }}'" 
                                        class="block w-full text-left py-2 text-lg font-bold heading-font transition-all border-l-4 pl-4"
                                        :class="activeCategory == '{{ $category->id }}' ? 'border-[var(--primary-color)] text-[var(--primary-color)]' : 'border-transparent text-slate-400 hover:text-slate-600'">
                                    {{ $category->name }}
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-16 p-8 bg-slate-900 text-white rounded-sm shadow-xl">
                            <h5 class="text-xs font-bold uppercase tracking-widest text-[var(--primary-color)] mb-4">Reservations</h5>
                            <p class="text-sm text-slate-400 mb-6">Experience {{ $restaurant->name }}. Book your table today.</p>
                            <a href="#" class="block w-full py-3 bg-[var(--primary-color)] text-white text-center text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-slate-900 transition-all">
                                {{ __('frontend.book_table') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Menu Items -->
                <div class="lg:col-span-3">
                    @foreach($restaurant->categories as $category)
                        <div x-show="activeCategory == '{{ $category->id }}'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-12">
                            
                            <div class="border-b border-slate-100 pb-8 mb-12">
                                <h2 class="text-4xl font-bold heading-font text-slate-900">{{ $category->name }}</h2>
                                @if($category->description)
                                    <p class="text-slate-500 mt-2">{{ $category->description }}</p>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-12">
                                @foreach($category->menuItems as $item)
                                    <div class="group">
                                        <div class="flex justify-between items-baseline mb-2">
                                            <h4 class="text-xl font-bold text-slate-900 group-hover:text-[var(--primary-color)] transition-colors">{{ $item->name }}</h4>
                                            <div class="flex-1 border-b border-dotted border-slate-200 mx-4"></div>
                                            <span class="font-bold text-slate-900">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($item->price, 2) }}</span>
                                        </div>
                                        <p class="text-sm text-slate-500 leading-relaxed">{{ $item->description }}</p>
                                        @if($item->ingredients->count() > 0)
                                            <div class="flex flex-wrap gap-2 mt-3">
                                                @foreach($item->ingredients as $ing)
                                                    <span class="text-[10px] px-2 py-1 bg-slate-100 text-slate-400 uppercase font-bold tracking-tighter">{{ $ing->name }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @if($restaurant->categories->count() == 0)
                        <div class="text-center py-24 bg-white rounded-sm shadow-sm border border-slate-100">
                            <p class="text-slate-400 italic">Menu is being finalized. Please check back soon.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
