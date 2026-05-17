@extends('guest-themes.boutique.layout')

@section('content')
    <!-- Inner Hero -->
    <section class="pt-48 pb-20 px-6 bg-slate-50">
        <div class="container mx-auto max-w-7xl">
            <div class="flex flex-col md:flex-row justify-between items-end gap-12">
                <div class="fade-in-up">
                    <h4 class="text-[var(--primary-color)] font-bold uppercase tracking-[0.3em] text-xs mb-6">{{ __('frontend.accommodation') }}</h4>
                    <h1 class="text-6xl md:text-8xl font-bold heading-font tracking-tighter uppercase leading-none">
                        {{ __('frontend.rooms') }}<br>
                        <span class="text-outline">& {{ __('frontend.suites') }}</span>
                    </h1>
                </div>
                <div class="max-w-md fade-in-up" style="transition-delay: 0.2s">
                    <p class="text-lg text-slate-500 font-medium">
                        {{ __('frontend.rooms_index_description') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms List -->
    <section class="py-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 gap-32">
                @foreach($rooms as $room)
                    <div class="flex flex-col {{ $loop->even ? 'lg:flex-row-reverse' : 'lg:flex-row' }} gap-16 items-center">
                        <div class="w-full lg:w-3/5 fade-in-up">
                            <div class="relative group overflow-hidden bg-slate-100 aspect-[16/9]">
                                <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                                <div class="absolute top-8 left-8 bg-white px-6 py-2 font-bold text-xs uppercase tracking-widest shadow-xl">
                                    {{ branch_or_hotel('currency', 'USD') }} {{ number_format($room->variants->min('price') ?? 0, 2) }} / {{ __('frontend.night') }}
                                </div>
                            </div>
                        </div>
                        <div class="w-full lg:w-2/5 fade-in-up" style="transition-delay: 0.2s">
                            <h2 class="text-4xl md:text-5xl font-bold heading-font tracking-tighter uppercase mb-6">{{ $room->name }}</h2>
                            <p class="text-slate-500 mb-8 leading-relaxed font-medium">
                                {{ strip_tags($room->description) }}
                            </p>
                            
                            <div class="grid grid-cols-2 gap-8 mb-10 border-y border-slate-100 py-8">
                                <div>
                                    <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">{{ __('frontend.capacity') }}</h4>
                                    <p class="text-sm font-bold uppercase">{{ $room->variants->max('capacity_adults') }} {{ __('frontend.guests') }}</p>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">{{ __('frontend.size') }}</h4>
                                    <p class="text-sm font-bold uppercase">{{ $room->size }} SQM</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-8">
                                <a href="{{ route('rooms.show', $room) }}" class="px-10 py-5 bg-slate-900 text-white font-bold uppercase tracking-widest text-xs hover:bg-[var(--primary-color)] transition-all">
                                    {{ __('frontend.view_details') }}
                                </a>
                                <a href="{{ route('rooms.show', $room) }}#booking" class="text-xs font-bold uppercase tracking-widest hover:text-[var(--primary-color)] transition flex items-center gap-2">
                                    {{ __('frontend.book_now') }} <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-32 flex justify-center">
                @if(method_exists($rooms, 'links'))
                    {{ $rooms->links() }}
                @endif
            </div>
        </div>
    </section>

    <!-- Services Banner -->
    <section class="py-24 px-6 bg-slate-900 text-white">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                <div class="text-center md:text-left fade-in-up">
                    <div class="text-[var(--primary-color)] text-3xl mb-6"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="text-xl font-bold heading-font uppercase mb-4">{{ __('frontend.safe_secure') }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ __('frontend.safe_secure_desc') }}</p>
                </div>
                <div class="text-center md:text-left fade-in-up" style="transition-delay: 0.1s">
                    <div class="text-[var(--primary-color)] text-3xl mb-6"><i class="fa-solid fa-clock"></i></div>
                    <h3 class="text-xl font-bold heading-font uppercase mb-4">{{ __('frontend.flexible_check') }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ __('frontend.flexible_check_desc') }}</p>
                </div>
                <div class="text-center md:text-left fade-in-up" style="transition-delay: 0.2s">
                    <div class="text-[var(--primary-color)] text-3xl mb-6"><i class="fa-solid fa-headset"></i></div>
                    <h3 class="text-xl font-bold heading-font uppercase mb-4">{{ __('frontend.support_247') }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ __('frontend.support_247_desc') }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
