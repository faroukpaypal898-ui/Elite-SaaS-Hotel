@extends('guest-themes.boutique.layout')

@section('content')
    <!-- Minimalist Restaurant Header -->
    <section class="pt-48 pb-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-end">
                <div class="lg:col-span-8">
                    <span class="text-[var(--primary-color)] font-bold tracking-[0.3em] uppercase text-xs mb-4 block">{{ $restaurant->type }}</span>
                    <h1 class="text-6xl md:text-8xl font-bold heading-font tracking-tighter leading-none mb-8 uppercase">
                        {{ $restaurant->name }}
                    </h1>
                    <p class="text-xl text-slate-500 max-w-2xl font-medium leading-relaxed">
                        {{ $restaurant->description ?? __('frontend.dining_description_boutique') }}
                    </p>
                </div>
                <div class="lg:col-span-4 lg:text-right">
                    <div class="inline-block p-8 bg-slate-900 text-white rounded-[2rem] shadow-2xl">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[var(--primary-color)] mb-2">Reservations</p>
                        <p class="text-sm mb-6 opacity-60">Limited tables available daily. We recommend booking in advance.</p>
                        <a href="#" class="inline-block px-8 py-3 bg-[var(--primary-color)] text-white text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-slate-900 transition-all rounded-full">
                            {{ __('frontend.book_table') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-24 px-6 bg-slate-50" x-data="{ activeCategory: '{{ $restaurant->categories->first()->id ?? '' }}' }">
        <div class="container mx-auto max-w-7xl">
            <!-- Category Tabs -->
            <div class="flex flex-wrap gap-4 mb-20 border-b border-slate-200 pb-8">
                @foreach($restaurant->categories as $category)
                    <button @click="activeCategory = '{{ $category->id }}'" 
                            class="px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest transition-all border-2"
                            :class="activeCategory == '{{ $category->id }}' ? 'bg-slate-900 text-white border-slate-900 shadow-xl' : 'bg-transparent text-slate-400 border-transparent hover:border-slate-200'">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <!-- Menu Content -->
            <div class="max-w-4xl mx-auto">
                @foreach($restaurant->categories as $category)
                    <div x-show="activeCategory == '{{ $category->id }}'" 
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="space-y-16">
                        
                        <div class="text-center">
                            <h2 class="text-4xl font-bold heading-font tracking-tight uppercase text-slate-900 mb-4">{{ $category->name }}</h2>
                            <p class="text-slate-400 max-w-md mx-auto">{{ $category->description }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-12">
                            @foreach($category->menuItems as $item)
                                <div class="group flex flex-col md:flex-row justify-between items-start md:items-center gap-6 pb-8 border-b border-slate-100 last:border-0">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-4 mb-2">
                                            <h4 class="text-2xl font-bold text-slate-900 group-hover:text-[var(--primary-color)] transition-colors">{{ $item->name }}</h4>
                                            @if($item->is_popular)
                                                <span class="px-2 py-0.5 bg-[var(--primary-color)]/10 text-[var(--primary-color)] text-[8px] font-black uppercase tracking-widest rounded">Signature</span>
                                            @endif
                                        </div>
                                        <p class="text-slate-500 text-sm leading-relaxed max-w-xl">{{ $item->description }}</p>
                                        <div class="flex flex-wrap gap-2 mt-4">
                                            @foreach($item->ingredients as $ing)
                                                <span class="text-[10px] font-bold text-slate-300 uppercase tracking-tighter">#{{ $ing->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="text-3xl font-bold heading-font text-slate-900 italic">
                                        {{ branch_or_hotel('currency', 'USD') }} {{ number_format($item->price, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @if($restaurant->categories->count() == 0)
                <div class="text-center py-32">
                    <p class="text-6xl font-bold text-slate-100 heading-font uppercase">Menu coming soon</p>
                </div>
            @endif
        </div>
    </section>
@endsection
