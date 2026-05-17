@extends('guest-themes.boutique.layout')

@section('content')
    <!-- Minimalist Header -->
    <section class="pt-48 pb-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <h1 class="text-7xl md:text-9xl font-bold heading-font tracking-tighter leading-none mb-8 uppercase">
                THE <span class="text-outline">CULINARY</span><br>SCENE
            </h1>
            <p class="text-xl text-slate-500 max-w-2xl font-medium">
                {{ __('frontend.boutique_dining_desc') }}
            </p>
        </div>
    </section>

    <section class="pb-32 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20">
                @forelse($restaurants as $restaurant)
                    <div class="group fade-in-up" style="transition-delay: {{ $loop->index * 0.1 }}s">
                        <div class="relative overflow-hidden aspect-[4/3] bg-slate-100 mb-8 rounded-[2rem] shadow-xl group-hover:shadow-2xl transition-all duration-500">
                            <img src="{{ $restaurant->image ? asset('storage/'.$restaurant->image) : asset('assets/frontend/img/restaurant/'.(($loop->index % 4) + 1).'.jpg') }}" 
                                 class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                            <div class="absolute top-6 left-6 px-4 py-2 bg-white/90 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest text-slate-900 shadow-sm">
                                {{ $restaurant->type }}
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-3xl md:text-4xl font-extrabold heading-font tracking-tight uppercase mb-4 group-hover:text-[var(--primary-color)] transition-colors">
                                    {{ $restaurant->name }}
                                </h3>
                                <p class="text-slate-500 leading-relaxed mb-8 max-w-md">
                                    {{ $restaurant->description ?? __('frontend.dining_description_boutique') }}
                                </p>
                                <div class="flex items-center gap-8">
                                    <a href="{{ $branch ? route('branch.dining.show', [$branch->slug, $restaurant->slug]) : route('dining.show', $restaurant->slug) }}" 
                                       class="group flex items-center gap-4 text-xs font-bold uppercase tracking-widest">
                                        <span class="w-8 h-[2px] bg-slate-900 group-hover:w-12 transition-all"></span>
                                        {{ __('frontend.view_menu') }}
                                    </a>
                                    <a href="#" class="text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-colors">
                                        {{ __('frontend.book_table') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-24">
                        <p class="text-9xl font-bold text-slate-50 heading-font">COMMING</p>
                        <p class="text-4xl font-bold text-slate-200 heading-font -mt-8 uppercase">Soon</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
