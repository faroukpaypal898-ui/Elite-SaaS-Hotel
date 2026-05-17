@props([
    'title',
    'subtitle' => null,
    'background' => null,
    'overlay' => 5,
    'isVideo' => false,
    'videoUrl' => null
])

@php
    $isVideo = $isVideo ?? false;
@endphp

<section class="relative w-full h-screen min-h-[600px] flex items-center justify-center overflow-hidden bg-slate-900" 
    @if(!$isVideo && $background) style="background-image: url('{{ $background }}'); background-size: cover; background-position: center; background-attachment: fixed;" @endif>
    
    @if($isVideo && $videoUrl)
        <video autoplay loop muted playsinline class="absolute top-0 left-0 w-full h-full object-cover z-0">
            <source src="{{ $videoUrl }}" type="video/mp4">
        </video>
    @endif
    
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/{{ $overlay * 10 }} z-10"></div>

    <!-- Content -->
    <div class="relative z-20 text-center px-4 w-full max-w-5xl mx-auto">
        @if($subtitle)
            <div class="text-[var(--primary-color)] text-sm md:text-lg tracking-[0.2em] uppercase font-semibold mb-4 opacity-0 animate-[fadeInUp_1s_ease-out_forwards]" style="animation-delay: 0.2s">
                {{ $subtitle }}
            </div>
        @endif
        
        <h1 class="text-white text-4xl md:text-6xl lg:text-7xl font-bold mb-8 leading-tight opacity-0 animate-[fadeInUp_1s_ease-out_forwards]" style="animation-delay: 0.4s; font-family: var(--font-heading, inherit);">
            {{ $title }}
        </h1>
        
        <div class="opacity-0 animate-[fadeInUp_1s_ease-out_forwards]" style="animation-delay: 0.6s">
            {{ $slot }}
        </div>
    </div>
</section>

<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
