@props([
    'images' => [],
    'columns' => 3,
    'aspect' => 'aspect-[4/3]',
])

@php
    $images = collect($images)->filter()->values();
    $colsClass = match((int)$columns) {
        2 => 'md:grid-cols-2',
        4 => 'md:grid-cols-2 lg:grid-cols-4',
        default => 'md:grid-cols-2 lg:grid-cols-3',
    };
@endphp

@if($images->isEmpty())
    <div class="text-center py-12 text-gray-400">
        {{ __('frontend.no_images_yet') }}
    </div>
@else
<div x-data="{ open: false, current: 0, images: {{ $images->map(fn($i) => is_array($i) ? ($i['url'] ?? $i['src'] ?? '') : $i)->toJson() }} }"
     class="w-full">

    <div class="grid grid-cols-1 {{ $colsClass }} gap-4">
        @foreach($images as $i => $img)
            @php
                $url = is_array($img) ? ($img['url'] ?? $img['src'] ?? '') : $img;
                $caption = is_array($img) ? ($img['caption'] ?? null) : null;
            @endphp
            <button type="button"
                    @click="open = true; current = {{ $i }}"
                    class="group relative {{ $aspect }} overflow-hidden rounded-lg bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[var(--primary-color)]">
                <img src="{{ $url }}"
                     alt="{{ $caption ?? __('frontend.gallery_image', ['n' => $i + 1]) }}"
                     loading="lazy"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition"></div>
                @if($caption)
                    <div class="absolute bottom-0 inset-x-0 p-3 text-white text-sm bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
                        {{ $caption }}
                    </div>
                @endif
            </button>
        @endforeach
    </div>

    {{-- Lightbox --}}
    <div x-show="open" x-cloak
         x-transition.opacity
         @keydown.escape.window="open = false"
         @keydown.arrow-left.window="current = (current - 1 + images.length) % images.length"
         @keydown.arrow-right.window="current = (current + 1) % images.length"
         class="fixed inset-0 z-[100] bg-black/95 flex items-center justify-center p-4">

        <button type="button" @click="open = false"
                class="absolute top-6 right-6 text-white text-3xl hover:text-[var(--primary-color)]"
                aria-label="{{ __('frontend.close') }}">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <button type="button" @click="current = (current - 1 + images.length) % images.length"
                class="absolute left-4 md:left-10 text-white text-2xl md:text-4xl hover:text-[var(--primary-color)]"
                aria-label="{{ __('frontend.previous') }}">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <img :src="images[current]" alt="" class="max-h-[85vh] max-w-[90vw] object-contain rounded">

        <button type="button" @click="current = (current + 1) % images.length"
                class="absolute right-4 md:right-10 text-white text-2xl md:text-4xl hover:text-[var(--primary-color)]"
                aria-label="{{ __('frontend.next') }}">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <div class="absolute bottom-6 inset-x-0 text-center text-white/70 text-sm">
            <span x-text="current + 1"></span> / <span x-text="images.length"></span>
        </div>
    </div>
</div>
@endif
