@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Inner Hero -->
    <div class="pt-40 pb-20 bg-slate-900 text-[#FDFBF7] text-center px-6 relative border-b-[12px] border-[var(--primary-color)] overflow-hidden">
        <img src="{{ asset('assets/frontend/img/slider/6.jpg') }}" class="absolute inset-0 w-full h-full object-cover z-0 opacity-40 mix-blend-luminosity sepia-[.3]">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent z-10"></div>
        
        <div class="relative z-20">
            <span class="text-[#D4AF37] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.checkout_subtitle') }}</span>
            <h1 class="text-5xl md:text-7xl font-normal heading-font mb-6" style="text-shadow: 2px 4px 10px rgba(0,0,0,0.5);">{{ __('frontend.checkout_title') }}</h1>
            <div class="gold-divider w-32 mx-auto"></div>
        </div>
    </div>

    <section class="py-24 bg-[#FDFBF7]" x-data="{ step: 1, total: {{ $total }} }">
        <div class="container mx-auto px-6 max-w-7xl">
            
            <!-- Elegant Step Indicator -->
            <div class="flex items-center justify-center mb-20">
                <div class="flex items-center gap-12 font-serif italic text-xl">
                    <div class="flex items-center gap-4 transition-opacity duration-500" :class="step === 1 ? 'opacity-100' : 'opacity-40'">
                        <span class="text-3xl text-[var(--primary-color)]">I.</span>
                        <span>{{ __('frontend.step_info') }}</span>
                    </div>
                    <div class="w-12 h-[1px] bg-[var(--primary-color)]/30"></div>
                    <div class="flex items-center gap-4 transition-opacity duration-500" :class="step === 2 ? 'opacity-100' : 'opacity-40'">
                        <span class="text-3xl text-[var(--primary-color)]">II.</span>
                        <span>{{ __('frontend.step_services') }}</span>
                    </div>
                    <div class="w-12 h-[1px] bg-[var(--primary-color)]/30"></div>
                    <div class="flex items-center gap-4 transition-opacity duration-500" :class="step === 3 ? 'opacity-100' : 'opacity-40'">
                        <span class="text-3xl text-[var(--primary-color)]">III.</span>
                        <span>{{ __('frontend.step_confirm') }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('booking.store') }}" method="POST" id="booking-form">
                @csrf
                <input type="hidden" name="check_in" value="{{ $checkIn->format('Y-m-d') }}">
                <input type="hidden" name="check_out" value="{{ $checkOut->format('Y-m-d') }}">
                @foreach($variants as $v)
                    <input type="hidden" name="room_variant_ids[]" value="{{ $v->id }}">
                @endforeach
                @if(current_branch())
                    <input type="hidden" name="branch_id" value="{{ current_branch()->id }}">
                @endif
                <input type="hidden" name="currency" value="{{ branch_or_hotel('currency', 'USD') }}">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                    <!-- Steps Content -->
                    <div class="lg:col-span-8">
                        
                        <!-- Step 1: Guest Information -->
                        <div x-show="step === 1" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0">
                            <div class="ornate-border p-2 bg-white">
                                <div class="p-10 border border-[var(--primary-color)]/20">
                                    <h2 class="text-3xl font-normal heading-font text-[var(--primary-color)] text-center mb-10">{{ __('frontend.guest_information') }}</h2>

                                    @guest
                                        <div class="border border-[var(--primary-color)]/30 p-6 mb-10 text-center">
                                            <p class="font-serif italic text-slate-600 mb-4">{{ __('frontend.returning_guest') }}</p>
                                            <a href="{{ route('login') }}" class="text-[var(--primary-color)] font-sans text-xs uppercase tracking-widest font-bold border-b border-[var(--primary-color)] pb-1 hover:text-slate-900 hover:border-slate-900 transition-all">
                                                {{ __('frontend.login') }}
                                            </a>
                                        </div>
                                    @endguest

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-3">{{ __('frontend.first_name') }}</label>
                                            <input type="text" name="guest_first_name" value="{{ old('guest_first_name', auth()->user() ? explode(' ', auth()->user()->name)[0] : '') }}" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/20 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-0 font-serif text-xl" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-3">{{ __('frontend.last_name') }}</label>
                                            <input type="text" name="guest_last_name" value="{{ old('guest_last_name', auth()->user() && count(explode(' ', auth()->user()->name)) > 1 ? explode(' ', auth()->user()->name)[1] : '') }}" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/20 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-0 font-serif text-xl" required>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-3">{{ __('frontend.email_address') }}</label>
                                            <input type="email" name="guest_email" value="{{ old('guest_email', auth()->user() ? auth()->user()->email : '') }}" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/20 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-0 font-serif text-xl" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-3">{{ __('frontend.phone_number') }}</label>
                                            <input type="tel" name="guest_phone" value="{{ old('guest_phone', auth()->user() ? auth()->user()->whatsapp_phone : '') }}" class="w-full bg-transparent border-b-2 border-[var(--primary-color)]/20 focus:border-[var(--primary-color)] focus:ring-0 h-12 px-0 font-serif text-xl" required>
                                        </div>
                                    </div>

                                    <div class="flex justify-center pt-6">
                                        <button type="button" @click="step = 2" class="px-12 py-4 bg-[var(--primary-color)] text-[#FDFBF7] font-serif italic text-xl border border-[var(--primary-color)] hover:bg-slate-900 hover:border-slate-900 transition-all duration-500 shadow-xl">
                                            {{ __('frontend.next_step') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Grand Experiences (Upsells) -->
                        <div x-show="step === 2" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0">
                            <div class="ornate-border p-2 bg-white">
                                <div class="p-10 border border-[var(--primary-color)]/20">
                                    <h2 class="text-3xl font-normal heading-font text-[var(--primary-color)] text-center mb-10">{{ __('frontend.enhance_stay') }}</h2>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-12">
                                        @foreach($upsells as $upsell)
                                        <div class="group relative p-6 border border-[var(--primary-color)]/10 hover:border-[var(--primary-color)] transition-all">
                                            <div class="flex items-center gap-6 mb-4">
                                                <div class="w-16 h-16 bg-[#FDFBF7] border border-[var(--primary-color)]/20 flex items-center justify-center text-3xl text-[var(--primary-color)]">
                                                    <i class="{{ $upsell->icon ?? 'fa-solid fa-crown' }}"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-normal font-serif text-xl text-[var(--primary-color)]">{{ $upsell->name }}</h4>
                                                    <p class="text-sm font-serif italic text-slate-500">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($upsell->price, 2) }}</p>
                                                </div>
                                            </div>
                                            <p class="text-sm text-slate-600 font-serif mb-6 leading-relaxed">{{ $upsell->description }}</p>
                                            <div class="flex justify-end">
                                                <div class="flex items-center gap-4">
                                                    <span class="text-xs uppercase tracking-widest font-sans font-bold text-slate-400">{{ __('frontend.quantity') }}</span>
                                                    <input type="number" name="upsells[{{ $upsell->id }}]" value="0" min="0" 
                                                           data-price="{{ $upsell->price }}"
                                                           class="w-20 bg-transparent border-b border-[var(--primary-color)] text-center font-serif text-lg py-1 focus:ring-0"
                                                           @input="total = {{ $total }} + calculateUpsells()">
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    <div class="flex justify-between items-center pt-6">
                                        <button type="button" @click="step = 1" class="text-slate-400 font-serif italic text-lg hover:text-[var(--primary-color)] transition-colors">
                                            {{ __('frontend.previous') }}
                                        </button>
                                        <button type="button" @click="step = 3" class="px-12 py-4 bg-[var(--primary-color)] text-[#FDFBF7] font-serif italic text-xl border border-[var(--primary-color)] hover:bg-slate-900 hover:border-slate-900 transition-all duration-500 shadow-xl">
                                            {{ __('frontend.next_step') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Final Confirmation -->
                        <div x-show="step === 3" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0">
                            <div class="ornate-border p-2 bg-white">
                                <div class="p-10 border border-[var(--primary-color)]/20">
                                    <h2 class="text-3xl font-normal heading-font text-[var(--primary-color)] text-center mb-10">{{ __('frontend.final_confirmation') }}</h2>

                                    <div class="mb-10">
                                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-4">{{ __('frontend.special_requests') }}</label>
                                        <textarea name="notes" rows="4" placeholder="{{ __('frontend.notes_placeholder') }}" class="w-full bg-[#FDFBF7] border border-[var(--primary-color)]/10 focus:border-[var(--primary-color)] focus:ring-0 p-6 font-serif text-lg italic resize-none"></textarea>
                                    </div>

                                    <div class="flex items-start gap-4 mb-12 p-6 bg-[#FDFBF7] ornate-border border-transparent">
                                        <input type="checkbox" id="terms-heritage" required class="mt-1 w-5 h-5 text-[var(--primary-color)] focus:ring-0 bg-transparent border-[var(--primary-color)]/30 rounded-none">
                                        <label for="terms-heritage" class="text-sm text-slate-600 font-serif italic leading-relaxed">
                                            {{ __('frontend.terms_agree') }}
                                        </label>
                                    </div>

                                    <div class="flex justify-between items-center pt-6">
                                        <button type="button" @click="step = 2" class="text-slate-400 font-serif italic text-lg hover:text-[var(--primary-color)] transition-colors">
                                            {{ __('frontend.previous') }}
                                        </button>
                                        <button type="submit" class="px-16 py-5 bg-[var(--primary-color)] text-[#FDFBF7] font-serif italic text-2xl border border-[var(--primary-color)] hover:bg-[#2C3E2D] transition-all duration-500 shadow-2xl">
                                            {{ __('frontend.complete_booking') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar: Summary -->
                    <div class="lg:col-span-4">
                        <div class="bg-[var(--primary-color)] text-[#FDFBF7] p-8 shadow-2xl sticky top-32 ornate-border">
                            <h3 class="text-2xl font-normal heading-font text-center mb-8">{{ __('frontend.booking_summary') }}</h3>
                            <div class="gold-divider w-16 mx-auto mb-8"></div>
                            
                            <div class="space-y-6 mb-8 pb-8 border-b border-[#FDFBF7]/20">
                                @foreach($variants as $v)
                                <div class="flex gap-4">
                                    <img src="{{ $v->room->main_image ? asset('storage/'.$v->room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="w-16 h-16 object-cover border border-[#D4AF37] sepia-[.4]">
                                    <div>
                                        <h4 class="font-normal font-heading text-lg leading-tight">{{ $v->room->name }}</h4>
                                        <p class="text-sm font-serif italic text-[#D4AF37]">{{ $v->name }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="space-y-4 mb-10 font-serif text-lg">
                                <div class="flex justify-between items-center">
                                    <span class="text-[#D4AF37]">{{ __('frontend.check_in') }}</span>
                                    <span>{{ $checkIn->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[#D4AF37]">{{ __('frontend.check_out') }}</span>
                                    <span>{{ $checkOut->format('d M Y') }}</span>
                                </div>
                            </div>

                            <div class="text-center bg-[#2C3E2D]/30 p-6 mb-8 ornate-border border-transparent">
                                <span class="text-[#D4AF37] font-bold uppercase tracking-widest text-xs font-sans block mb-2">{{ __('frontend.total_tariff') }}</span>
                                <div class="text-4xl font-normal heading-font">
                                    {{ branch_or_hotel('currency', 'USD') }} <span x-text="total.toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                                </div>
                            </div>
                            
                            <p class="text-center text-[10px] text-[#D4AF37] uppercase tracking-widest font-sans">
                                <i class="fa-solid fa-lock mr-1"></i> {{ __('frontend.secure_checkout') }}
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        function calculateUpsells() {
            let upsellTotal = 0;
            const upsellInputs = document.querySelectorAll('input[name^="upsells"]');
            upsellInputs.forEach(input => {
                const quantity = parseInt(input.value) || 0;
                const price = parseFloat(input.getAttribute('data-price')) || 0;
                upsellTotal += quantity * price;
            });
            return upsellTotal;
        }
    </script>
@endsection
