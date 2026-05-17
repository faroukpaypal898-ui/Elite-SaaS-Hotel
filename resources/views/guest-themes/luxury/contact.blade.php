@extends('guest-themes.luxury.layout')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 500px; width: 100%; z-index: 10; }
        .whatsapp-float {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            background-color: #128c7e;
        }
    </style>
@endpush

@section('content')
    <!-- Inner Hero -->
    <x-guest.hero 
        :title="__('frontend.contact_us')" 
        :subtitle="__('frontend.get_in_touch')"
        :background="asset('assets/frontend/img/slider/5.jpg')"
        :overlay="6" />

    @php
        $entity = $branch ?? $hotel;
        $contactInfo = is_array($entity->contact_info) ? $entity->contact_info : json_decode($entity->contact_info ?? '{}', true);
        $whatsapp = $contactInfo['whatsapp'] ?? ($entity->phone ?? null);
        $email = $entity->email ?? null;
        $address = $entity->address ?? null;
        $lat = $entity->latitude ?? null;
        $lng = $entity->longitude ?? null;
    @endphp

    <section class="py-24 bg-[#FBF9F6]">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                <!-- Contact Info -->
                <div class="lg:col-span-1 space-y-10 fade-in-up">
                    <div>
                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-8">{{ __('frontend.contact_details') }}</h2>
                        <p class="text-slate-600 mb-8 leading-relaxed">
                            {{ __('frontend.contact_desc') }}
                        </p>
                    </div>

                    @if($address)
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full border border-[var(--primary-color)] flex items-center justify-center text-[var(--primary-color)] flex-shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 uppercase tracking-wider text-sm mb-1">{{ __('frontend.address') }}</h4>
                            <p class="text-slate-600">{{ $address }}</p>
                        </div>
                    </div>
                    @endif

                    @if($whatsapp)
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full border border-[var(--primary-color)] flex items-center justify-center text-[var(--primary-color)] flex-shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 uppercase tracking-wider text-sm mb-1">{{ __('frontend.phone') }}</h4>
                            <a href="tel:{{ $whatsapp }}" class="text-slate-600 hover:text-[var(--primary-color)] transition">{{ $whatsapp }}</a>
                        </div>
                    </div>
                    @endif

                    @if($email)
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full border border-[var(--primary-color)] flex items-center justify-center text-[var(--primary-color)] flex-shrink-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 uppercase tracking-wider text-sm mb-1">{{ __('frontend.email') }}</h4>
                            <a href="mailto:{{ $email }}" class="text-slate-600 hover:text-[var(--primary-color)] transition">{{ $email }}</a>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2 fade-in-up" style="transition-delay: 0.2s">
                    <div class="bg-white p-10 shadow-xl rounded-sm border border-slate-100">
                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-8">{{ __('frontend.send_message') }}</h2>
                        
                        @if(session('success'))
                            <div class="bg-green-50 text-green-700 p-4 rounded mb-6 border border-green-200">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ $branch ? route('branch.contact.store', $branch->slug) : route('contact.store') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.name') }}</label>
                                    <input type="text" name="name" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.email') }}</label>
                                    <input type="email" name="email" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4" required>
                                </div>
                            </div>
                            <div class="mb-6">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.subject') }}</label>
                                <input type="text" name="subject" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] h-12 px-4">
                            </div>
                            <div class="mb-8">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">{{ __('frontend.message') }}</label>
                                <textarea name="message" rows="5" class="w-full bg-[#FBF9F6] border-none rounded focus:ring-2 focus:ring-[var(--primary-color)] p-4" required></textarea>
                            </div>
                            <button type="submit" class="inline-block px-10 py-4 bg-slate-900 text-white uppercase tracking-widest text-sm font-bold hover:bg-[var(--primary-color)] transition-colors w-full md:w-auto">
                                {{ __('frontend.send') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <div id="map"></div>

    <!-- WhatsApp Button -->
    @if($whatsapp)
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="whatsapp-float" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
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
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var marker = L.marker([lat, lng]).addTo(map)
                .bindPopup('<b>{{ $siteName }}</b><br>{{ $address }}')
                .openPopup();
        });
    </script>
@endpush
