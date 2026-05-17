@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Inner Hero -->
    <x-guest.hero 
        :title="__('frontend.checkout_title')" 
        :subtitle="__('frontend.checkout_subtitle')"
        :background="asset('assets/frontend/img/slider/6.jpg')"
        :overlay="7" />

    <section class="py-24 bg-[#FBF9F6]" x-data="{ step: 1, total: {{ $total }} }">
        <div class="container mx-auto px-6 max-w-7xl">
            <!-- Step Indicator -->
            <div class="flex items-center justify-center mb-16">
                <div class="flex items-center w-full max-w-3xl">
                    <div class="relative flex flex-col items-center flex-1">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full transition-colors duration-500" 
                             :class="step >= 1 ? 'bg-[var(--primary-color)] text-white' : 'bg-slate-200 text-slate-500'">1</div>
                        <span class="absolute -bottom-8 text-xs font-bold uppercase tracking-widest">{{ __('frontend.step_info') }}</span>
                    </div>
                    <div class="flex-1 h-1 transition-colors duration-500" :class="step >= 2 ? 'bg-[var(--primary-color)]' : 'bg-slate-200'"></div>
                    <div class="relative flex flex-col items-center flex-1">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full transition-colors duration-500" 
                             :class="step >= 2 ? 'bg-[var(--primary-color)] text-white' : 'bg-slate-200 text-slate-500'">2</div>
                        <span class="absolute -bottom-8 text-xs font-bold uppercase tracking-widest">{{ __('frontend.step_services') }}</span>
                    </div>
                    <div class="flex-1 h-1 transition-colors duration-500" :class="step >= 3 ? 'bg-[var(--primary-color)]' : 'bg-slate-200'"></div>
                    <div class="relative flex flex-col items-center flex-1">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full transition-colors duration-500" 
                             :class="step >= 3 ? 'bg-[var(--primary-color)] text-white' : 'bg-slate-200 text-slate-500'">3</div>
                        <span class="absolute -bottom-8 text-xs font-bold uppercase tracking-widest">{{ __('frontend.step_confirm') }}</span>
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

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                    <!-- Main Content Steps -->
                    <div class="lg:col-span-2">
                        
                        <!-- Step 1: Guest Information -->
                        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="bg-white p-10 rounded-xl shadow-sm border border-slate-100">
                                <h2 class="text-3xl font-bold heading-font text-slate-900 mb-8 pb-4 border-b border-slate-100">
                                    {{ __('frontend.guest_information') }}
                                </h2>

                                @guest
                                    <div class="bg-indigo-50 border border-indigo-100 text-indigo-800 p-6 rounded-lg mb-8 flex items-center justify-between">
                                        <div>
                                            <h4 class="font-bold mb-1">{{ __('frontend.returning_guest') }}</h4>
                                            <p class="text-sm opacity-80">{{ __('frontend.login_for_faster') }}</p>
                                        </div>
                                        <a href="{{ route('login') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-md text-sm font-bold uppercase tracking-wider hover:bg-indigo-700 transition">
                                            {{ __('frontend.login') }}
                                        </a>
                                    </div>
                                @endguest

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.first_name') }} *</label>
                                        <input type="text" name="guest_first_name" value="{{ old('guest_first_name', auth()->user() ? explode(' ', auth()->user()->name)[0] : '') }}" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.last_name') }} *</label>
                                        <input type="text" name="guest_last_name" value="{{ old('guest_last_name', auth()->user() && count(explode(' ', auth()->user()->name)) > 1 ? explode(' ', auth()->user()->name)[1] : '') }}" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4" required>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.email_address') }} *</label>
                                        <input type="email" name="guest_email" value="{{ old('guest_email', auth()->user() ? auth()->user()->email : '') }}" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.phone_number') }} *</label>
                                        <input type="tel" name="guest_phone" value="{{ old('guest_phone', auth()->user() ? auth()->user()->whatsapp_phone : '') }}" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4" required>
                                    </div>
                                </div>

                                <div class="mt-12 flex justify-end">
                                    <button type="button" @click="step = 2" class="px-10 py-4 bg-slate-900 text-white font-bold uppercase tracking-widest text-xs rounded hover:bg-[var(--primary-color)] transition-colors">
                                        {{ __('frontend.next_step') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Additional Services (Upsells) -->
                        <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="bg-white p-10 rounded-xl shadow-sm border border-slate-100">
                                <h2 class="text-3xl font-bold heading-font text-slate-900 mb-8 pb-4 border-b border-slate-100">
                                    {{ __('frontend.enhance_stay') }}
                                </h2>
                                <p class="text-slate-500 mb-10">{{ __('frontend.upsells_desc') }}</p>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    @foreach($upsells as $upsell)
                                    <div class="group relative bg-[#FBF9F6] p-6 rounded-xl border border-transparent hover:border-[var(--primary-color)]/30 transition-all">
                                        <div class="flex items-start gap-5">
                                            <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center text-3xl text-[var(--primary-color)] shadow-sm">
                                                <i class="{{ $upsell->icon ?? 'fa-solid fa-plus' }}"></i>
                                            </div>
                                            <div class="flex-1">
                                                <h4 class="font-bold text-slate-800 mb-1">{{ $upsell->name }}</h4>
                                                <p class="text-xs text-slate-500 mb-3">{{ $upsell->description }}</p>
                                                <div class="flex items-center justify-between">
                                                    <span class="font-bold text-[var(--primary-color)]">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($upsell->price, 2) }}</span>
                                                    <div class="flex items-center gap-3">
                                                        <input type="number" name="upsells[{{ $upsell->id }}]" value="0" min="0" 
                                                               data-price="{{ $upsell->price }}"
                                                               class="w-16 bg-white border-slate-200 rounded text-center text-sm h-8"
                                                               @input="total = {{ $total }} + calculateUpsells()">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="mt-12 flex justify-between">
                                    <button type="button" @click="step = 1" class="px-8 py-4 border border-slate-200 text-slate-500 font-bold uppercase tracking-widest text-xs rounded hover:bg-slate-50">
                                        {{ __('frontend.previous') }}
                                    </button>
                                    <button type="button" @click="step = 3" class="px-10 py-4 bg-slate-900 text-white font-bold uppercase tracking-widest text-xs rounded hover:bg-[var(--primary-color)] transition-colors">
                                        {{ __('frontend.next_step') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="bg-white p-10 rounded-xl shadow-sm border border-slate-100">
                                <h2 class="text-3xl font-bold heading-font text-slate-900 mb-8 pb-4 border-b border-slate-100">
                                    {{ __('frontend.final_confirmation') }}
                                </h2>

                                <div class="bg-slate-50 p-8 rounded-xl mb-8">
                                    <h4 class="font-bold mb-4 uppercase tracking-widest text-xs text-slate-400">{{ __('frontend.special_requests') }}</h4>
                                    <textarea name="notes" rows="4" placeholder="{{ __('frontend.notes_placeholder') }}" class="w-full bg-white border-slate-100 rounded focus:ring-[var(--primary-color)] p-4"></textarea>
                                </div>

                                <div class="flex items-start gap-3 mb-8">
                                    <input type="checkbox" id="terms" required class="mt-1 rounded text-[var(--primary-color)] focus:ring-[var(--primary-color)]">
                                    <label for="terms" class="text-sm text-slate-500">
                                        {{ __('frontend.terms_agree') }}
                                    </label>
                                </div>

                                <div class="flex justify-between">
                                    <button type="button" @click="step = 2" class="px-8 py-4 border border-slate-200 text-slate-500 font-bold uppercase tracking-widest text-xs rounded hover:bg-slate-50">
                                        {{ __('frontend.previous') }}
                                    </button>
                                    <button type="submit" class="px-12 py-4 bg-[var(--primary-color)] text-white font-bold uppercase tracking-widest text-xs rounded hover:bg-slate-900 transition-colors shadow-xl">
                                        {{ __('frontend.complete_booking') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar: Booking Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-slate-900 text-white p-8 rounded-xl shadow-2xl sticky top-32">
                            <h3 class="text-2xl font-bold heading-font mb-8">{{ __('frontend.booking_summary') }}</h3>
                            
                            <div class="space-y-6 mb-8 pb-8 border-b border-slate-700">
                                @foreach($variants as $v)
                                <div class="flex gap-4">
                                    <img src="{{ $v->room->main_image ? asset('storage/'.$v->room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="w-16 h-16 object-cover rounded-lg border border-slate-700">
                                    <div>
                                        <h4 class="font-bold font-heading">{{ $v->room->name }}</h4>
                                        <p class="text-sm text-slate-400">{{ $v->name }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="space-y-4 mb-8 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-400">{{ __('frontend.check_in') }}</span>
                                    <span class="font-bold">{{ $checkIn->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-400">{{ __('frontend.check_out') }}</span>
                                    <span class="font-bold">{{ $checkOut->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b border-slate-700">
                                    <span class="text-slate-400">{{ __('frontend.duration') }}</span>
                                    <span class="font-bold">{{ $nights }} {{ __('frontend.nights') }}</span>
                                </div>
                            </div>

                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between items-center text-lg">
                                    <span class="text-slate-300">{{ __('frontend.total_amount') }}</span>
                                    <span class="font-bold text-[var(--primary-color)] text-2xl">
                                        {{ branch_or_hotel('currency', 'USD') }} <span x-text="total.toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                                    </span>
                                </div>
                            </div>
                            
                            <p class="text-center text-[10px] text-slate-500 uppercase tracking-widest">
                                <i class="fa-solid fa-lock text-[var(--primary-color)] mr-1"></i> {{ __('frontend.secure_checkout') }}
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
