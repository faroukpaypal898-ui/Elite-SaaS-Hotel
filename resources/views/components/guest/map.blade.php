@props([
    'latitude' => null,
    'longitude' => null,
    'zoom' => 15,
    'height' => '420px',
    'title' => null,
    'address' => null,
    'showDirections' => true,
])

@php
    $hasCoords = $latitude !== null && $longitude !== null;
    $mapId = 'map_' . \Illuminate\Support\Str::random(8);
@endphp

@if(!$hasCoords)
    <div class="rounded-xl border border-dashed border-gray-300 p-8 text-center text-gray-500 text-sm">
        {{ __('frontend.location_not_set') }}
    </div>
@else
    @once
        @push('styles')
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                  integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        @endpush
    @endonce

    <div {{ $attributes->merge(['class' => 'relative rounded-xl overflow-hidden shadow-md border border-gray-100']) }}>
        <div id="{{ $mapId }}" style="height: {{ $height }};"></div>

        @if($title || $address || $showDirections)
            <div class="absolute top-4 left-4 right-4 md:right-auto md:max-w-sm bg-white/95 backdrop-blur rounded-lg shadow-lg p-4 z-[400]">
                @if($title)<div class="font-bold text-gray-900">{{ $title }}</div>@endif
                @if($address)<div class="text-sm text-gray-600 mt-1">{{ $address }}</div>@endif
                @if($showDirections)
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $latitude }},{{ $longitude }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 mt-3 text-sm font-medium text-[var(--primary-color)] hover:underline">
                        <i class="fa-solid fa-diamond-turn-right"></i>
                        {{ __('frontend.get_directions') }}
                    </a>
                @endif
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof L === 'undefined') return;
            const map = L.map(@json($mapId), { scrollWheelZoom: false })
                .setView([{{ $latitude }}, {{ $longitude }}], {{ (int) $zoom }});
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            L.marker([{{ $latitude }}, {{ $longitude }}]).addTo(map)
                @if($title) .bindPopup(@json($title)) @endif ;
            map.once('focus', () => map.scrollWheelZoom.enable());
        });
    </script>
    @endpush
@endif
