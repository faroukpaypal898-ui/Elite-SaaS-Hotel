@extends('guest-themes.boutique.layout')

@section('content')
    <div class="pt-32 pb-12 bg-slate-50 rounded-b-4xl md:rounded-b-[4rem] text-center px-6">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold heading-font text-slate-900 mb-4">{{ __('frontend.checkout_title') }}</h1>
        <p class="text-lg text-slate-500 font-medium">{{ __('frontend.checkout_subtitle') }}</p>
    </div>

    <section class="py-16 bg-white mb-24" x-data="{ step: 1, total: {{ $total }} }">
        <div class="container mx-auto px-6 max-w-7xl">
            <!-- Step Navigation -->
            <div class="flex items-center justify-center gap-4 mb-16">
                <template x-for="i in [1, 2, 3]">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl transition-all duration-300"
                             :class="step >= i ? 'bg-[var(--primary-color)] text-white shadow-lg' : 'bg-slate-100 text-slate-400'"
                             x-text="i"></div>
                        <div x-show="i < 3" class="w-12 h-1 rounded-full transition-all duration-500"
                             :class="step > i ? 'bg-[var(--primary-color)]' : 'bg-slate-100'"></div>
                    </div>
                </template>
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

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- Steps Content -->
                    <div class="lg:col-span-7">
                        
                        <!-- Step 1: Guest Details -->
                        <div x-show="step === 1" x-transition>
                            <div class="bg-white p-8 md:p-10 rounded-4xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100">
                                <h2 class="text-2xl font-extrabold heading-font text-slate-900 mb-8">{{ __('frontend.guest_information') }}</h2>

                                @guest
                                    <div class="bg-slate-50 p-6 rounded-3xl mb-8 flex flex-col sm:flex-row items-center justify-between gap-4 border border-slate-100">
                                        <p class="text-slate-600 font-medium text-sm">{{ __('frontend.returning_guest') }}</p>
                                        <a href="{{ route('login') }}" class="px-6 py-2 bg-white text-slate-900 border border-slate-200 rounded-full font-bold text-sm hover:bg-slate-900 hover:text-white transition-all">
                                            {{ __('frontend.login') }}
                                        </a>
                                    </div>
                                @endguest

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.first_name') }}</label>
                                        <input type="text" name="guest_first_name" value="{{ old('guest_first_name', auth()->user() ? explode(' ', auth()->user()->name)[0] : '') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-4 font-medium" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.last_name') }}</label>
                                        <input type="text" name="guest_last_name" value="{{ old('guest_last_name', auth()->user() && count(explode(' ', auth()->user()->name)) > 1 ? explode(' ', auth()->user()->name)[1] : '') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-4 font-medium" required>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.email_address') }}</label>
                                        <input type="email" name="guest_email" value="{{ old('guest_email', auth()->user() ? auth()->user()->email : '') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-4 font-medium" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.phone_number') }}</label>
                                        <input type="tel" name="guest_phone" value="{{ old('guest_phone', auth()->user() ? auth()->user()->whatsapp_phone : '') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-4 font-medium" required>
                                    </div>
                                </div>

                                <button type="button" @click="step = 2" class="btn-blob w-full h-16 bg-slate-900 text-white font-bold rounded-full text-lg">
                                    {{ __('frontend.next_step') }}
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Upsells -->
                        <div x-show="step === 2" x-transition>
                            <div class="bg-white p-8 md:p-10 rounded-4xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100">
                                <h2 class="text-2xl font-extrabold heading-font text-slate-900 mb-8">{{ __('frontend.enhance_stay') }}</h2>
                                
                                <div class="grid grid-cols-1 gap-6 mb-12">
                                    @foreach($upsells as $upsell)
                                    <div class="flex items-center gap-6 p-6 bg-slate-50 rounded-3xl border-2 border-transparent hover:border-[var(--primary-color)]/20 transition-all">
                                        <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center text-3xl text-[var(--primary-color)] shadow-sm">
                                            <i class="{{ $upsell->icon ?? 'fa-solid fa-plus' }}"></i>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="text-lg font-bold text-slate-900 mb-1 leading-tight">{{ $upsell->name }}</h4>
                                            <p class="text-sm text-slate-500 font-medium mb-3">{{ $upsell->description }}</p>
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-[var(--primary-color)] text-lg">{{ branch_or_hotel('currency', 'USD') }} {{ number_format($upsell->price, 2) }}</span>
                                                <input type="number" name="upsells[{{ $upsell->id }}]" value="0" min="0" 
                                                       data-price="{{ $upsell->price }}"
                                                       class="w-20 bg-white border-slate-100 rounded-xl text-center font-bold h-10"
                                                       @input="total = {{ $total }} + calculateUpsells()">
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="flex gap-4">
                                    <button type="button" @click="step = 1" class="w-1/3 h-16 border-2 border-slate-100 text-slate-400 font-bold rounded-full">
                                        {{ __('frontend.back') }}
                                    </button>
                                    <button type="button" @click="step = 3" class="flex-1 h-16 bg-slate-900 text-white font-bold rounded-full text-lg">
                                        {{ __('frontend.next_step') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div x-show="step === 3" x-transition>
                            <div class="bg-white p-8 md:p-10 rounded-4xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100">
                                <h2 class="text-2xl font-extrabold heading-font text-slate-900 mb-8">{{ __('frontend.final_confirmation') }}</h2>

                                <div class="mb-8">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">{{ __('frontend.special_requests') }}</label>
                                    <textarea name="notes" rows="4" class="w-full bg-slate-50 border-none rounded-3xl focus:ring-2 focus:ring-[var(--primary-color)] p-6 font-medium" placeholder="{{ __('frontend.notes_placeholder') }}"></textarea>
                                </div>

                                <div class="bg-slate-50 p-6 rounded-3xl mb-12 flex items-start gap-4">
                                    <input type="checkbox" id="terms-boutique" required class="mt-1 rounded-lg text-[var(--primary-color)] focus:ring-[var(--primary-color)] border-slate-300 w-6 h-6">
                                    <label for="terms-boutique" class="text-sm text-slate-500 font-medium">
                                        {{ __('frontend.terms_agree') }}
                                    </label>
                                </div>

                                <div class="flex gap-4">
                                    <button type="button" @click="step = 2" class="w-1/3 h-16 border-2 border-slate-100 text-slate-400 font-bold rounded-full">
                                        {{ __('frontend.back') }}
                                    </button>
                                    <button type="submit" class="btn-blob flex-1 h-16 bg-[var(--primary-color)] text-white font-bold rounded-full text-lg">
                                        {{ __('frontend.complete_booking') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Summary -->
                    <div class="lg:col-span-5">
                        <div class="bg-slate-900 text-white p-8 md:p-10 rounded-4xl shadow-2xl sticky top-32">
                            <h3 class="text-2xl font-extrabold heading-font mb-8">{{ __('frontend.booking_summary') }}</h3>
                            
                            <div class="space-y-4 mb-8">
                                @foreach($variants as $v)
                                <div class="flex gap-4 p-4 bg-slate-800 rounded-3xl">
                                    <img src="{{ $v->room->main_image ? asset('storage/'.$v->room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" class="w-16 h-16 object-cover rounded-2xl">
                                    <div class="flex flex-col justify-center">
                                        <h4 class="font-bold text-base leading-tight">{{ $v->room->name }}</h4>
                                        <p class="text-xs text-slate-400 font-medium">{{ $v->name }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="bg-slate-800 p-6 rounded-3xl mb-8 space-y-4 font-medium text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-400">{{ __('frontend.stay') }}</span>
                                    <span>{{ $checkIn->format('d M') }} - {{ $checkOut->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-400">{{ __('frontend.duration') }}</span>
                                    <span>{{ $nights }} {{ __('frontend.nights') }}</span>
                                </div>
                            </div>

                            <div class="flex justify-between items-center mb-8 px-2">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-xs">{{ __('frontend.total_amount') }}</span>
                                <span class="text-3xl font-extrabold heading-font text-[var(--primary-color)]">
                                    {{ branch_or_hotel('currency', 'USD') }} <span x-text="total.toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                                </span>
                            </div>

                            <div class="pt-8 border-t border-slate-800 text-center">
                                <p class="text-xs text-slate-500 font-medium flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-shield-halved text-[var(--primary-color)] text-lg"></i>
                                    {{ __('frontend.secure_checkout') }}
                                </p>
                            </div>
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
