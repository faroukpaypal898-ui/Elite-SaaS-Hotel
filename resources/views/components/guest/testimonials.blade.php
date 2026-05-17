@props([
    'testimonials' => null,
    'title' => null,
    'subtitle' => null,
    'autoplay' => true,
])

@php
    // Default sample if none provided (real implementation should pass DB-backed reviews)
    $items = collect($testimonials ?? [
        [
            'name'    => 'Sarah Johnson',
            'role'    => __('frontend.guest'),
            'rating'  => 5,
            'text'    => __('frontend.testimonial_sample_1'),
            'avatar'  => null,
            'country' => '🇺🇸',
        ],
        [
            'name'    => 'Ahmed Hassan',
            'role'    => __('frontend.guest'),
            'rating'  => 5,
            'text'    => __('frontend.testimonial_sample_2'),
            'avatar'  => null,
            'country' => '🇪🇬',
        ],
        [
            'name'    => 'Marie Dubois',
            'role'    => __('frontend.guest'),
            'rating'  => 4,
            'text'    => __('frontend.testimonial_sample_3'),
            'avatar'  => null,
            'country' => '🇫🇷',
        ],
    ])->values();
@endphp

<section class="py-20 px-6 bg-gray-50">
    <div class="container mx-auto max-w-6xl">
        @if($title || $subtitle)
            <div class="text-center mb-14">
                @if($subtitle)
                    <div class="text-[var(--primary-color)] text-sm tracking-[0.2em] uppercase font-semibold mb-3">
                        {{ $subtitle }}
                    </div>
                @endif
                @if($title)
                    <h2 class="text-3xl md:text-5xl font-bold text-gray-900" style="font-family: var(--font-heading, inherit);">
                        {{ $title }}
                    </h2>
                @endif
            </div>
        @endif

        <div x-data="{
                current: 0,
                count: {{ $items->count() }},
                next() { this.current = (this.current + 1) % this.count },
                prev() { this.current = (this.current - 1 + this.count) % this.count },
                @if($autoplay)
                init() { setInterval(() => this.next(), 7000) }
                @endif
             }"
             class="relative">

            <div class="overflow-hidden">
                <div class="flex transition-transform duration-700 ease-out"
                     :style="`transform: translateX(-${current * 100}%)`">
                    @foreach($items as $t)
                        <div class="w-full flex-shrink-0 px-4">
                            <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12 text-center">
                                <div class="text-[var(--primary-color)] mb-4 text-2xl">
                                    @for($i = 0; $i < ($t['rating'] ?? 5); $i++)<i class="fa-solid fa-star"></i>@endfor
                                </div>
                                <blockquote class="text-lg md:text-xl text-gray-700 leading-relaxed italic mb-8">
                                    “{{ $t['text'] }}”
                                </blockquote>
                                <div class="flex items-center justify-center gap-4">
                                    @if(!empty($t['avatar']))
                                        <img src="{{ $t['avatar'] }}" alt="{{ $t['name'] }}" class="w-14 h-14 rounded-full object-cover">
                                    @else
                                        <div class="w-14 h-14 rounded-full bg-[var(--primary-color)]/10 flex items-center justify-center text-xl font-bold text-[var(--primary-color)]">
                                            {{ \Illuminate\Support\Str::substr($t['name'], 0, 1) }}
                                        </div>
                                    @endif
                                    <div class="text-left rtl:text-right">
                                        <div class="font-bold text-gray-900">{{ $t['name'] }} <span class="ms-1">{{ $t['country'] ?? '' }}</span></div>
                                        @if(!empty($t['role']))
                                            <div class="text-sm text-gray-500">{{ $t['role'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($items->count() > 1)
                <button type="button" @click="prev()"
                        class="absolute top-1/2 -translate-y-1/2 left-0 md:-left-4 w-11 h-11 rounded-full bg-white shadow-lg flex items-center justify-center hover:bg-[var(--primary-color)] hover:text-white transition"
                        aria-label="{{ __('frontend.previous') }}">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" @click="next()"
                        class="absolute top-1/2 -translate-y-1/2 right-0 md:-right-4 w-11 h-11 rounded-full bg-white shadow-lg flex items-center justify-center hover:bg-[var(--primary-color)] hover:text-white transition"
                        aria-label="{{ __('frontend.next') }}">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <div class="flex justify-center gap-2 mt-8">
                    @foreach($items as $i => $_)
                        <button type="button" @click="current = {{ $i }}"
                                :class="current === {{ $i }} ? 'bg-[var(--primary-color)] w-8' : 'bg-gray-300'"
                                class="h-2 rounded-full transition-all w-2"
                                aria-label="{{ __('frontend.go_to_slide', ['n' => $i + 1]) }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
