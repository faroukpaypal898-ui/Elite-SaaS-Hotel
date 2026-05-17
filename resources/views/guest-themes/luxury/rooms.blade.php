@extends('guest-themes.luxury.layout')

@section('content')
    <!-- Inner Hero -->
    <x-guest.hero 
        :title="__('frontend.rooms_suites')" 
        :subtitle="__('frontend.accommodation')"
        :background="asset('assets/frontend/img/slider/2.jpg')"
        :overlay="6" />

    <!-- Rooms List -->
    <section class="py-24 bg-[#FBF9F6]">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <x-guest.advanced-search-sidebar :branches="$branches" :allAmenities="$allAmenities" />
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    @if($rooms->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @foreach($rooms as $room)
                                <div class="fade-in-up">
                                    <x-guest.room-card :room="$room" />
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-16 flex justify-center">
                            @if(method_exists($rooms, 'appends'))
                                {{ $rooms->appends(request()->query())->links() }}
                            @endif
                        </div>
                    @else
                        <div class="text-center py-16 bg-white rounded-xl shadow-sm border border-slate-100">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-[var(--primary-color)] text-3xl">
                                <i class="fa-solid fa-bed"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">{{ __('frontend.no_rooms_found') }}</h3>
                            <p class="text-slate-500 mb-8 max-w-md mx-auto">{{ __('frontend.no_rooms_desc') }}</p>
                            <a href="{{ current_branch() ? route('branch.rooms.index', current_branch()->slug) : route('rooms.index') }}" class="inline-block px-8 py-3 bg-[var(--primary-color)] text-white uppercase tracking-widest text-xs font-bold hover:bg-slate-900 transition-colors">
                                {{ __('frontend.clear_filters') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
