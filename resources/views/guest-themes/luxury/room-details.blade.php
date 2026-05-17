@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Inner Hero -->
    <x-guest.hero 
        :title="$room->name" 
        :subtitle="__('frontend.room_details')"
        :background="$room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/slider/3.jpg')"
        :overlay="7" />

    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="fade-in-up">
                        <div class="flex flex-wrap items-center gap-6 mb-8 pb-8 border-b border-slate-100">
                            <div class="flex items-center gap-2 text-slate-500">
                                <i class="fa-solid fa-user-group text-[var(--primary-color)]"></i>
                                <span class="text-sm font-medium uppercase tracking-wider">{{ __('frontend.capacity') }}: {{ $room->variants->max('capacity_adults') ?? 2 }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-500">
                                <i class="fa-solid fa-expand text-[var(--primary-color)]"></i>
                                <span class="text-sm font-medium uppercase tracking-wider">{{ __('frontend.size') }}: {{ $room->size ?? 30 }} m²</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-500">
                                <i class="fa-solid fa-bed text-[var(--primary-color)]"></i>
                                <span class="text-sm font-medium uppercase tracking-wider">{{ __('frontend.bed') }}: {{ __('frontend.king_bed') }}</span>
                            </div>
                        </div>

                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-6">{{ __('frontend.overview') }}</h2>
                        <div class="prose prose-slate max-w-none mb-12 text-slate-600 leading-relaxed">
                            {!! $room->description !!}
                        </div>

                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-6">{{ __('frontend.room_amenities') }}</h2>
                        <div class="mb-12">
                            <x-guest.amenity-grid :amenities="$room->amenities" />
                        </div>
                    </div>

                    <!-- Room Gallery -->
                    @if($room->images && count($room->images) > 0)
                    <div class="fade-in-up">
                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-6">{{ __('frontend.gallery') }}</h2>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($room->images as $img)
                            <a href="{{ asset('storage/'.$img->image_path) }}" data-lity class="block group overflow-hidden rounded-xl">
                                <img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $room->name }}" class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-700">
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Upsells -->
                    @if(isset($upsells) && $upsells->count() > 0)
                    <div class="mt-16 fade-in-up">
                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-6">{{ __('frontend.available_upsells') }}</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($upsells as $upsell)
                            <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                                <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center text-2xl text-[var(--primary-color)]">
                                    <i class="{{ $upsell->icon ?? 'fa-solid fa-plus' }}"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $upsell->name }}</h4>
                                    <p class="text-xs text-slate-500">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($upsell->price, 2) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar / Booking Form -->
                <div class="lg:col-span-1">
                    <div class="bg-[#FBF9F6] p-8 rounded-2xl shadow-xl sticky top-32 border border-slate-100 fade-in-up">
                        <div class="text-center mb-8">
                            <div class="text-sm text-slate-500 uppercase tracking-widest font-bold mb-2">{{ __('frontend.starting_from') }}</div>
                            <div class="text-4xl font-bold heading-font text-[var(--primary-color)]">
                                {{ branch_or_hotel('currency', 'USD') }} {{ number_format($room->variants->min('price') ?? 0, 2) }}
                                <span class="text-sm text-slate-500 font-normal">/ {{ __('frontend.night') }}</span>
                            </div>
                        </div>

                        <form action="{{ current_branch() ? route('branch.booking.checkout', ['branch' => current_branch()->slug]) : route('booking.checkout') }}" method="GET" class="space-y-4" id="booking-form">
                            @if(current_branch())
                                <input type="hidden" name="branch_id" value="{{ current_branch()->id }}">
                            @endif
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.select_variant') }}</label>
                                <select name="variant_id" id="variant_id" class="w-full bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent h-12 px-4" required>
                                    @foreach($room->variants as $variant)
                                        <option value="{{ $variant->id }}" data-price="{{ $variant->price }}">
                                            {{ $variant->name }} - {{ branch_or_hotel('currency', 'USD') }} {{ number_format($variant->price, 2) }}/{{ __('frontend.night') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.check_in') }}</label>
                                <input type="date" name="check_in" id="check_in" value="{{ request('check_in', now()->format('Y-m-d')) }}" class="w-full bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent h-12 px-4" required>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.check_out') }}</label>
                                <input type="date" name="check_out" id="check_out" value="{{ request('check_out', now()->addDay()->format('Y-m-d')) }}" class="w-full bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent h-12 px-4" required>
                            </div>

                            <div class="p-4 bg-slate-900 rounded-xl text-white mt-8">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs text-slate-400">{{ __('frontend.total_price') }}</span>
                                    <span class="text-xl font-bold heading-font" id="total-price-display">
                                        {{ branch_or_hotel('currency', 'USD') }} 0.00
                                    </span>
                                </div>
                                <p class="text-[10px] text-slate-500 italic">{{ __('frontend.price_calc_note') }}</p>
                            </div>

                            <button type="submit" class="w-full h-14 mt-4 bg-[var(--primary-color)] text-white uppercase tracking-widest text-xs font-bold hover:bg-slate-800 transition-colors rounded-lg flex items-center justify-center gap-2">
                                <span>{{ __('frontend.book_now') }}</span>
                                <i class="fa-solid fa-arrow-right rtl:rotate-180"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Similar Rooms -->
            @if(isset($similarRooms) && $similarRooms->count() > 0)
            <div class="mt-24">
                <div class="flex justify-between items-end mb-10">
                    <div>
                        <span class="text-[var(--primary-color)] font-bold uppercase tracking-widest text-xs block mb-2">{{ __('frontend.related_rooms') }}</span>
                        <h2 class="text-4xl font-bold heading-font text-slate-900">{{ __('frontend.similar_rooms') }}</h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($similarRooms as $similar)
                        <x-guest.room-card :room="$similar" />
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
        
        // Initial calculation
        calculateTotal();
    </script>
    @endpush
@endsection
