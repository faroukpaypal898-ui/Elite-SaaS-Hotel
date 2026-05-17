@extends('guest-themes.heritage.layout')

@section('content')
    <!-- Inner Hero -->
    <div class="pt-40 pb-20 bg-[var(--primary-color)] text-[#FDFBF7] text-center px-6 relative border-b-8 border-[#D4AF37]">
        <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="relative z-10">
            <span class="text-[#D4AF37] tracking-[0.3em] uppercase text-xs font-bold font-sans block mb-4">{{ __('frontend.accommodation') }}</span>
            <h1 class="text-5xl md:text-7xl font-normal heading-font mb-6">{{ __('frontend.rooms_suites') }}</h1>
            <div class="gold-divider w-32 mx-auto"></div>
        </div>
    </div>

    <!-- Rooms List -->
    <section class="py-24">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="ornate-border p-1 bg-white">
                        <x-guest.advanced-search-sidebar :branches="isset($branches) ? $branches : collect()" :allAmenities="isset($allAmenities) ? $allAmenities : collect()" />
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    @if($rooms->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            @foreach($rooms as $room)
                                <div class="fade-in bg-[#FDFBF7] text-slate-800 p-2 ornate-border" style="transition-delay: {{ ($loop->index % 4) * 0.1 }}s">
                                    <x-guest.room-card :room="$room" />
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-20 flex justify-center fade-in">
                            {{ $rooms->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-20 px-6 ornate-border max-w-2xl mx-auto fade-in bg-white">
                            <div class="text-[var(--primary-color)] text-5xl mb-6">
                                <i class="fa-solid fa-key"></i>
                            </div>
                            <h3 class="text-3xl font-normal heading-font text-[var(--primary-color)] mb-4">{{ __('frontend.no_rooms_found') }}</h3>
                            <p class="text-slate-600 mb-8 font-serif italic text-lg">{{ __('frontend.no_rooms_desc') }}</p>
                            <a href="{{ $branch ? route('branch.rooms.index', $branch->slug) : route('rooms.index') }}" class="inline-block px-8 py-3 border border-[var(--primary-color)] text-[var(--primary-color)] font-sans text-xs uppercase tracking-widest font-bold hover:bg-[var(--primary-color)] hover:text-white transition-colors duration-500">
                                {{ __('frontend.clear_filters') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
