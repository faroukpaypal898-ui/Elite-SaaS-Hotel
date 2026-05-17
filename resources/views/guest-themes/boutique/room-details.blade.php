@extends('guest-themes.boutique.layout')

@section('content')
    <!-- Inner Hero -->
    <section class="relative h-[60vh] min-h-[500px] flex items-end pb-20 px-6 overflow-hidden">
        <div class="absolute inset-0 bg-slate-200">
            <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        </div>
        <div class="container mx-auto max-w-7xl relative z-10">
            <div class="fade-in-up">
                <h4 class="text-[var(--primary-color)] font-bold uppercase tracking-[0.3em] text-xs mb-6">{{ __('frontend.room_detail') }}</h4>
                <h1 class="text-6xl md:text-8xl font-bold heading-font tracking-tighter uppercase leading-none text-white">
                    {{ $room->name }}
                </h1>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-24 px-6 bg-white">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
                <!-- Left Column -->
                <div class="lg:col-span-8">
                    <div class="mb-16 fade-in-up">
                        <h3 class="text-3xl font-bold heading-font uppercase mb-8 border-b border-slate-100 pb-6">{{ __('frontend.description') }}</h3>
                        <div class="text-lg text-slate-500 leading-relaxed font-medium space-y-6">
                            {!! $room->description !!}
                        </div>
                    </div>

                    <div class="mb-16 fade-in-up">
                        <h3 class="text-3xl font-bold heading-font uppercase mb-8 border-b border-slate-100 pb-6">{{ __('frontend.amenities') }}</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                            @foreach($room->amenities as $amenity)
                                <div class="flex items-center gap-4 group">
                                    <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all">
                                        <i class="fa-solid {{ $amenity->icon ?? 'fa-check' }} text-sm"></i>
                                    </div>
                                    <span class="text-sm font-bold uppercase tracking-widest">{{ $amenity->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if($room->images->count() > 0)
                    <div class="mb-16 fade-in-up">
                        <h3 class="text-3xl font-bold heading-font uppercase mb-8 border-b border-slate-100 pb-6">{{ __('frontend.gallery') }}</h3>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($room->images as $image)
                                <div class="aspect-square bg-slate-100 overflow-hidden">
                                    <img src="{{ asset('storage/'.$image->image_path) }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Right Column (Booking Widget) -->
                <div class="lg:col-span-4">
                    <div id="booking" class="sticky top-32 bg-slate-50 p-10 border border-slate-100 fade-in-up">
                        <div class="mb-10 text-center">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">{{ __('frontend.starting_from') }}</p>
                            <h3 class="text-4xl font-bold heading-font">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($room->variants->min('price') ?? 0, 2) }}</h3>
                        </div>

                        <form action="{{ $branch ? route('branch.booking.checkout', [$branch->slug]) : route('booking.checkout') }}" method="GET" class="space-y-6">
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">{{ __('frontend.select_variant') }}</label>
                                <select name="variant_id" class="w-full px-6 py-4 bg-white border border-slate-200 text-sm font-bold uppercase focus:border-[var(--primary-color)] outline-none transition-all" required>
                                    @foreach($room->variants as $variant)
                                        <option value="{{ $variant->id }}">
                                            {{ $variant->name }} - {{ branch_or_hotel('currency', 'USD') }} {{ number_format($variant->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">{{ __('frontend.check_in') }}</label>
                                    <input type="date" name="check_in" class="w-full px-4 py-4 bg-white border border-slate-200 text-sm font-bold focus:border-[var(--primary-color)] outline-none transition-all" required min="{{ date('Y-m-d') }}">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">{{ __('frontend.check_out') }}</label>
                                    <input type="date" name="check_out" class="w-full px-4 py-4 bg-white border border-slate-200 text-sm font-bold focus:border-[var(--primary-color)] outline-none transition-all" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">{{ __('frontend.adults') }}</label>
                                    <select name="adults" class="w-full px-4 py-4 bg-white border border-slate-200 text-sm font-bold focus:border-[var(--primary-color)] outline-none transition-all">
                                        @for($i=1; $i<=($room->variants->max('capacity_adults') ?? 2); $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">{{ __('frontend.children') }}</label>
                                    <select name="children" class="w-full px-4 py-4 bg-white border border-slate-200 text-sm font-bold focus:border-[var(--primary-color)] outline-none transition-all">
                                        @for($i=0; $i<=($room->variants->max('capacity_children') ?? 2); $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-6 bg-slate-900 text-white font-bold uppercase tracking-[0.2em] text-xs hover:bg-[var(--primary-color)] transition-all transform hover:-translate-y-1">
                                {{ __('frontend.reserve_now') }}
                            </button>
                        </form>
                        
                        <p class="mt-8 text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <i class="fa-solid fa-lock mr-2"></i> {{ __('frontend.secure_booking') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
