@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Inner Hero -->
    <div class="pt-40 pb-20 bg-slate-900 text-[#FDFBF7] text-center px-6 relative border-b-[12px] border-[var(--primary-color)] overflow-hidden">
        <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/slider/3.jpg') }}" alt="{{ $room->name }}" class="absolute inset-0 w-full h-full object-cover z-0 opacity-40 mix-blend-luminosity sepia-[.3]">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent z-10"></div>
        
        <div class="relative z-20">
            <span class="text-[#D4AF37] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.room_details') }}</span>
            <h1 class="text-5xl md:text-7xl font-normal heading-font mb-6" style="text-shadow: 2px 4px 10px rgba(0,0,0,0.5);">{{ $room->name }}</h1>
            <div class="gold-divider w-32 mx-auto"></div>
        </div>
    </div>

    <section class="py-24">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                <!-- Main Content -->
                <div class="lg:col-span-8 fade-in">
                    
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-8 mb-12 pb-8 border-b border-[var(--primary-color)]/20 font-serif italic text-lg text-slate-600">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-user-group text-[var(--primary-color)]"></i>
                            <span>{{ __('frontend.capacity') }} {{ $room->variants->max('capacity_adults') ?? 2 }} {{ __('frontend.guests') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-expand text-[var(--primary-color)]"></i>
                            <span>{{ $room->size ?? 30 }} {{ __('frontend.sqm') }}</span>
                        </div>
                    </div>

                    <h2 class="text-4xl font-normal heading-font text-[var(--primary-color)] mb-6">{{ __('frontend.overview') }}</h2>
                    <div class="prose prose-lg max-w-none mb-12 text-slate-700 leading-relaxed font-serif">
                        {!! $room->description !!}
                    </div>

                    <h2 class="text-4xl font-normal heading-font text-[var(--primary-color)] mb-6">{{ __('frontend.room_amenities') }}</h2>
                    <div class="mb-16">
                        <x-guest.amenity-grid :amenities="$room->amenities" />
                    </div>

                    <!-- Room Gallery -->
                    @if($room->images && count($room->images) > 0)
                    <div class="mb-16">
                        <h2 class="text-4xl font-normal heading-font text-[var(--primary-color)] mb-8">{{ __('frontend.gallery') }}</h2>
                        <div class="grid grid-cols-2 gap-6">
                            @foreach($room->images as $img)
                            <a href="{{ asset('storage/'.$img->image_path) }}" data-lity class="block group ornate-border p-1 bg-white">
                                <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $room->name }}" class="w-full h-56 object-cover sepia-[.2] group-hover:sepia-0 transition duration-700">
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Upsells -->
                    @if(isset($upsells) && $upsells->count() > 0)
                    <div class="mt-16 fade-in">
                        <h2 class="text-4xl font-normal heading-font text-[var(--primary-color)] mb-8">{{ __('frontend.available_upsells') }}</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            @foreach($upsells as $upsell)
                            <div class="flex items-center gap-6 p-6 bg-[#FDFBF7] ornate-border">
                                <div class="w-16 h-16 bg-white border border-[var(--primary-color)]/20 flex items-center justify-center text-3xl text-[var(--primary-color)]">
                                    <i class="{{ $upsell->icon ?? 'fa-solid fa-plus' }}"></i>
                                </div>
                                <div>
                                    <h4 class="font-normal font-serif text-xl text-[var(--primary-color)]">{{ $upsell->name }}</h4>
                                    <p class="text-sm text-slate-500 font-serif italic">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($upsell->price, 2) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar / Booking Form -->
                <div class="lg:col-span-4 fade-in" style="transition-delay: 0.2s">
                    <div class="bg-[#FDFBF7] p-8 shadow-2xl sticky top-32 ornate-border">
                        <div class="text-center mb-8 pb-6 border-b border-[var(--primary-color)]/20">
                            <div class="text-xs text-slate-500 uppercase tracking-widest font-bold font-sans mb-3">{{ __('frontend.starting_from') }}</div>
                            <div class="text-5xl font-normal heading-font text-[var(--primary-color)]">
                                {{ branch_or_hotel('currency', 'USD') }} {{ number_format($room->variants->min('price') ?? 0, 2) }}
                            </div>
                            <div class="text-sm text-slate-500 font-serif italic mt-2">{{ __('frontend.per_night') }}</div>
                        </div>

                        <form action="{{ route('booking.process') }}" method="GET" class="space-y-6" id="booking-form">
                            @if(current_branch())
                                <input type="hidden" name="branch_id" value="{{ current_branch()->id }}">
                            @endif
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-700 font-sans uppercase tracking-wider mb-2">{{ __('frontend.select_variant') }}</label>
                                <select name="variant_id" id="variant_id" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-2 font-serif text-lg text-[var(--primary-color)]" required>
                                    @foreach($room->variants as $variant)
                                        <option value="{{ $variant->id }}" data-price="{{ $variant->price }}">
                                            {{ $variant->name }} - {{ branch_or_hotel('currency', 'USD') }} {{ number_format($variant->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 font-sans uppercase tracking-wider mb-2">{{ __('frontend.check_in') }}</label>
                                <input type="date" name="check_in" id="check_in" value="{{ request('check_in', now()->format('Y-m-d')) }}" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-2 font-serif text-lg text-[var(--primary-color)]" required>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-700 font-sans uppercase tracking-wider mb-2">{{ __('frontend.check_out') }}</label>
                                <input type="date" name="check_out" id="check_out" value="{{ request('check_out', now()->addDay()->format('Y-m-d')) }}" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-2 font-serif text-lg text-[var(--primary-color)]" required>
                            </div>

                            <div class="p-6 bg-[var(--primary-color)] text-[#FDFBF7] ornate-border mt-8">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs uppercase tracking-widest font-bold font-sans">{{ __('frontend.total') }}</span>
                                    <span class="text-3xl font-normal heading-font" id="total-price-display">
                                        {{ branch_or_hotel('currency', 'USD') }} 0.00
                                    </span>
                                </div>
                            </div>

                            <button type="submit" class="w-full h-14 mt-8 bg-[var(--primary-color)] text-[#FDFBF7] font-serif italic text-xl hover:bg-[#2C3E2D] transition-colors duration-500 border border-[var(--primary-color)]">
                                {{ __('frontend.book_now') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Similar Rooms -->
            @if(isset($similarRooms) && $similarRooms->count() > 0)
            <div class="mt-32">
                <div class="text-center mb-16">
                    <span class="text-[#D4AF37] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.similar_rooms') }}</span>
                    <h2 class="text-5xl font-normal heading-font text-[var(--primary-color)]">{{ __('frontend.related_chambers') }}</h2>
                    <div class="gold-divider w-24 mx-auto mt-6"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    @foreach($similarRooms as $similar)
                        <div class="p-2 bg-[#FDFBF7] ornate-border">
                            <x-guest.room-card :room="$similar" />
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    @push('scripts')
    <script>
        function calculateTotal() {
            const checkIn = new Date(document.getElementById('check_in').value);
            const checkOut = new Date(document.getElementById('check_out').value);
            const variantSelect = document.getElementById('variant_id');
            const price = parseFloat(variantSelect.options[variantSelect.selectedIndex].getAttribute('data-price'));
            
            if (checkIn && checkOut && checkOut > checkIn) {
                const diffTime = Math.abs(checkOut - checkIn);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                const total = diffDays * price;
                
                document.getElementById('total-price-display').innerText = `{{ branch_or_hotel('currency', 'USD') }} ${total.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
            } else {
                document.getElementById('total-price-display').innerText = `{{ branch_or_hotel('currency', 'USD') }} 0.00`;
            }
        }

        document.getElementById('check_in').addEventListener('change', calculateTotal);
        document.getElementById('check_out').addEventListener('change', calculateTotal);
        document.getElementById('variant_id').addEventListener('change', calculateTotal);
        
        calculateTotal();
    </script>
    @endpush
@endsection
