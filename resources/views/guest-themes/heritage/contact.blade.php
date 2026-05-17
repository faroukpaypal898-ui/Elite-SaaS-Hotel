@extends('guest-themes.heritage.layout')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 400px; width: 100%; border: 1px solid var(--primary-color); z-index: 10; filter: sepia(0.3); }
        .whatsapp-float {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 0;
            padding: 15px 25px;
            text-align: center;
            font-family: var(--font-heading);
            font-style: italic;
            font-size: 18px;
            border: 1px solid #D4AF37;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.2);
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.5s ease;
        }
        .whatsapp-float:hover {
            background-color: #128c7e;
            transform: translateY(-5px);
        }
    </style>
@endpush

@section('content')
    <!-- Inner Hero -->
    <div class="pt-40 pb-20 bg-[var(--primary-color)] text-[#FDFBF7] text-center px-6 relative border-b-8 border-[#D4AF37]">
        <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="relative z-10">
            <span class="text-[#D4AF37] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.contact_us') }}</span>
            <h1 class="text-5xl md:text-7xl font-normal heading-font mb-6">{{ __('frontend.get_in_touch') }}</h1>
            <div class="gold-divider w-32 mx-auto"></div>
        </div>
    </div>

    @php
        $entity = $branch ?? $hotel;
        $contactInfo = is_array($entity->contact_info) ? $entity->contact_info : json_decode($entity->contact_info ?? '{}', true);
        $whatsapp = $contactInfo['whatsapp'] ?? ($entity->phone ?? null);
        $email = $entity->email ?? null;
        $address = $entity->address ?? null;
        $lat = $entity->latitude ?? null;
        $lng = $entity->longitude ?? null;
    @endphp

    <section class="py-24 bg-[#FDFBF7]">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Contact Info -->
                <div class="lg:col-span-1 fade-in">
                    <h2 class="text-4xl font-normal heading-font text-[var(--primary-color)] mb-8">{{ __('frontend.contact_details') }}</h2>
                    <p class="text-slate-600 mb-10 leading-relaxed font-serif text-lg italic">
                        {{ __('frontend.contact_desc') }}
                    </p>

                    <div class="space-y-8 font-serif mb-12">
                        @if($address)
                        <div class="flex items-start gap-4 pb-6 border-b border-[var(--primary-color)]/20">
                            <i class="fa-solid fa-map-location-dot text-[var(--primary-color)] text-2xl mt-1"></i>
                            <div>
                                <h4 class="font-bold text-slate-900 uppercase tracking-widest text-xs font-sans mb-2">{{ __('frontend.address') }}</h4>
                                <p class="text-slate-700 text-lg">{{ $address }}</p>
                            </div>
                        </div>
                        @endif

                        @if($whatsapp)
                        <div class="flex items-start gap-4 pb-6 border-b border-[var(--primary-color)]/20">
                            <i class="fa-solid fa-phone-volume text-[var(--primary-color)] text-2xl mt-1"></i>
                            <div>
                                <h4 class="font-bold text-slate-900 uppercase tracking-widest text-xs font-sans mb-2">{{ __('frontend.phone') }}</h4>
                                <a href="tel:{{ $whatsapp }}" class="text-slate-700 text-lg hover:text-[var(--primary-color)] transition">{{ $whatsapp }}</a>
                            </div>
                        </div>
                        @endif

                        @if($email)
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-envelope-open-text text-[var(--primary-color)] text-2xl mt-1"></i>
                            <div>
                                <h4 class="font-bold text-slate-900 uppercase tracking-widest text-xs font-sans mb-2">{{ __('frontend.email') }}</h4>
                                <a href="mailto:{{ $email }}" class="text-slate-700 text-lg hover:text-[var(--primary-color)] transition">{{ $email }}</a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Map -->
                    <div id="map" class="shadow-2xl"></div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-1 fade-in" style="transition-delay: 0.2s">
                    <div class="ornate-border p-2 bg-white">
                        <div class="p-10 border border-[var(--primary-color)]/20">
                            <div class="text-center mb-8">
                                <h2 class="text-3xl font-normal heading-font text-[var(--primary-color)] mb-4">{{ __('frontend.send_message') }}</h2>
                                <div class="gold-divider w-16 mx-auto"></div>
                            </div>

                            @if(session('success'))
                                <div class="bg-green-50 text-green-800 p-4 mb-6 border border-green-200 text-center font-serif italic">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ $branch ? route('branch.contact.store', $branch->slug) : route('contact.store') }}" method="POST" class="space-y-6">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-2">{{ __('frontend.name') }}</label>
                                    <input type="text" name="name" class="w-full bg-transparent border-b border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 h-10 px-0 font-serif text-lg" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-2">{{ __('frontend.email') }}</label>
                                    <input type="email" name="email" class="w-full bg-transparent border-b border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 h-10 px-0 font-serif text-lg" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-2">{{ __('frontend.subject') }}</label>
                                    <input type="text" name="subject" class="w-full bg-transparent border-b border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 h-10 px-0 font-serif text-lg">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest font-sans mb-2">{{ __('frontend.message') }}</label>
                                    <textarea name="message" rows="4" class="w-full bg-transparent border-b border-[var(--primary-color)]/30 focus:border-[var(--primary-color)] focus:ring-0 p-0 font-serif text-lg resize-none" required></textarea>
                                </div>
                                <button type="submit" class="w-full h-14 mt-4 bg-[var(--primary-color)] text-[#FDFBF7] font-serif italic text-xl hover:bg-[#2C3E2D] transition-colors duration-500">
                                    {{ __('frontend.send') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WhatsApp Button -->
    @if($whatsapp)
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="whatsapp-float" target="_blank">
        <i class="fa-brands fa-whatsapp text-2xl"></i>
        <span>{{ __('frontend.instant_message') }}</span>
    </a>
    @endif
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var lat = {{ $lat ?? 30.0444 }};
            var lng = {{ $lng ?? 31.2357 }};
            var map = L.map('map', {
                scrollWheelZoom: false
            }).setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map);
        });
    </script>
@endpush
