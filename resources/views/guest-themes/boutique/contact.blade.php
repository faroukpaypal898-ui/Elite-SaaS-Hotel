@extends('guest-themes.boutique.layout')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 400px; width: 100%; border-radius: 2rem; z-index: 10; }
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 20px;
            padding: 10px 20px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3);
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        .whatsapp-float:hover {
            transform: translateY(-5px);
            background-color: #128c7e;
        }
    </style>
@endpush

@section('content')
    <div class="pt-32 pb-12 bg-white text-center px-6">
        <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold heading-font text-slate-900 mb-4">{{ __('frontend.contact_us') }}</h1>
        <p class="text-lg text-slate-500">{{ __('frontend.get_in_touch') }}</p>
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

    <section class="py-16 bg-white mb-24">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="bg-slate-50 rounded-4xl md:rounded-[4rem] p-8 md:p-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    
                    <!-- Contact Info -->
                    <div>
                        <h2 class="text-3xl font-bold heading-font text-slate-900 mb-8">{{ __('frontend.contact_details') }}</h2>
                        
                        <div class="space-y-8 mb-12">
                            @if($email)
                            <div>
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-xs block mb-1">Email</span>
                                <a href="mailto:{{ $email }}" class="text-xl md:text-2xl font-bold text-slate-900 hover:text-[var(--primary-color)] transition">{{ $email }}</a>
                            </div>
                            @endif

                            @if($whatsapp)
                            <div>
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-xs block mb-1">Phone / WhatsApp</span>
                                <a href="tel:{{ $whatsapp }}" class="text-xl md:text-2xl font-bold text-slate-900 hover:text-[var(--primary-color)] transition">{{ $whatsapp }}</a>
                            </div>
                            @endif

                            @if($address)
                            <div>
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-xs block mb-1">Location</span>
                                <p class="text-lg font-medium text-slate-700">{{ $address }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Map -->
                        <div id="map" class="shadow-lg"></div>
                    </div>

                    <!-- Contact Form -->
                    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl flex flex-col justify-center">
                        @if(session('success'))
                            <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 font-medium">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ $branch ? route('branch.contact.store', $branch->slug) : route('contact.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <div>
                                <input type="text" name="name" placeholder="{{ __('frontend.name') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-6 font-medium" required>
                            </div>
                            <div>
                                <input type="email" name="email" placeholder="{{ __('frontend.email') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-6 font-medium" required>
                            </div>
                            <div>
                                <input type="text" name="subject" placeholder="{{ __('frontend.subject') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] h-14 px-6 font-medium">
                            </div>
                            <div>
                                <textarea name="message" rows="4" placeholder="{{ __('frontend.message') }}" class="w-full bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] p-6 font-medium" required></textarea>
                            </div>
                            <button type="submit" class="btn-blob w-full h-14 bg-slate-900 text-white font-bold rounded-full text-lg">
                                {{ __('frontend.send') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WhatsApp Button -->
    @if($whatsapp)
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="whatsapp-float" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
        <span>WhatsApp</span>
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
