@extends('layouts.frontend')

@section('title', __('frontend.rooms_suites') . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/rooms/03.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle">{{ $settings['site_name'] ?? 'Rixos' }}</div>
                <div class="title">{{ __('frontend.rooms') }} <span>&</span> {{ __('frontend.suites') ?? 'Suites' }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Rooms 1 -->
<section class="rooms1 section-padding">
    <div class="container">
        <!-- Search Filter Bar -->
        <div class="row mb-50">
            <div class="col-md-12">
                <div class="booking-inner clearfix bg-darkgray p-4 rounded-3xl border border-slate-700 shadow-xl">
                    <form action="{{ route('rooms.index') }}" method="GET" class="form1 clearfix">
                        <div class="col1 c1">
                            <div class="input1_wrapper">
                                <label class="text-white text-xs uppercase tracking-widest font-bold mb-2 d-block">{{ __('frontend.check_in') }}</label>
                                <div class="input1_inner">
                                    <input type="text" name="check_in" class="form-control input datepicker bg-slate-800 border-slate-700 text-white" placeholder="{{ __('frontend.check_in') }}" value="{{ request('check_in') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col1 c2">
                            <div class="input1_wrapper">
                                <label class="text-white text-xs uppercase tracking-widest font-bold mb-2 d-block">{{ __('frontend.check_out') }}</label>
                                <div class="input1_inner">
                                    <input type="text" name="check_out" class="form-control input datepicker bg-slate-800 border-slate-700 text-white" placeholder="{{ __('frontend.check_out') }}" value="{{ request('check_out') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col2 c3">
                            <div class="select1_wrapper">
                                <label class="text-white text-xs uppercase tracking-widest font-bold mb-2 d-block">{{ __('frontend.adults') }}</label>
                                <div class="select1_inner">
                                    <select name="adults" class="select2 select" style="width: 100%">
                                        <option value="1" {{ request('adults') == '1' ? 'selected' : '' }}>1 {{ __('frontend.adult') }}</option>
                                        <option value="2" {{ request('adults') == '2' ? 'selected' : '' }}>2 {{ __('frontend.adults') }}</option>
                                        <option value="3" {{ request('adults') == '3' ? 'selected' : '' }}>3 {{ __('frontend.adults') }}</option>
                                        <option value="4" {{ request('adults') == '4' ? 'selected' : '' }}>4 {{ __('frontend.adults') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col2 c4">
                            <div class="select1_wrapper">
                                <label class="text-white text-xs uppercase tracking-widest font-bold mb-2 d-block">{{ __('frontend.children') }}</label>
                                <div class="select1_inner">
                                    <select name="children" class="select2 select" style="width: 100%">
                                        <option value="0" {{ request('children') == '0' ? 'selected' : '' }}>0 {{ __('frontend.children') }}</option>
                                        <option value="1" {{ request('children') == '1' ? 'selected' : '' }}>1 {{ __('frontend.child') }}</option>
                                        <option value="2" {{ request('children') == '2' ? 'selected' : '' }}>2 {{ __('frontend.children') }}</option>
                                        <option value="3" {{ request('children') == '3' ? 'selected' : '' }}>3 {{ __('frontend.children') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col3 c6">
                            <label class="d-none d-md-block opacity-0">{{ __('frontend.submit') }}</label>
                            <button type="submit" class="btn-form1-submit w-100">{{ __('frontend.update_search') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if(request()->filled('check_in') || request()->filled('adults'))
            <div class="row mb-40">
                <div class="col-md-12">
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 text-slate-800">{{ __('frontend.showing_results_for') }}: 
                                <span class="text-indigo-600">
                                    {{ request('adults', 1) }} {{ request('adults', 1) > 1 ? __('frontend.adults') : __('frontend.adult') }}, {{ request('children', 0) }} {{ request('children', 0) == 1 ? __('frontend.child') : __('frontend.children') }}
                                    @if(request('check_in')) {{ __('frontend.from_label') }} {{ request('check_in') }} @endif
                                    @if(request('check_out')) {{ __('frontend.to_label') }} {{ request('check_out') }} @endif
                                    @if(request('branch_id')) 
                                        {{ __('frontend.in_label') }} {{ $branches->where('id', request('branch_id'))->first()->name ?? 'Selected Branch' }} 
                                    @endif
                                </span>
                            </h5>
                        </div>
                        <a href="{{ route('rooms.index') }}" class="text-sm font-bold text-slate-400 hover:text-red-500 transition-all uppercase tracking-widest">
                            <i class="fa-solid fa-xmark mr-1"></i> {{ __('frontend.clear_filter') }}
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            @forelse($rooms as $room)
            <div class="col-lg-6 col-md-12 mb-30">
                <div class="item">
                    <div class="img"> 
                        <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" alt="{{ $room->name }}">
                    </div>
                    <div class="wrap">
                        <div class="cont">
                            <div class="price">{{ __('frontend.from') }} ${{ $room->variants->min('price') ?? '0' }} <span>/ {{ __('frontend.night') }}</span></div>
                            <h3><a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a></h3>
                            <div class="details"> 
                                <span><i class="fa-thin fa-bed-front"></i>{{ $room->variants->count() }} {{ __('frontend.variants') }}</span> 
                                <span><i class="fa-thin fa-user-group"></i> {{ __('frontend.max_guests') }} {{ $room->variants->max('capacity_adults') }} {{ __('frontend.guests') }}</span> 
                            </div>
                        </div>
                        <div class="arrow"> <a href="{{ route('rooms.show', $room) }}"><span class="fa-regular fa-arrow-right"></span></a> </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="mb-20">
                    <i class="fa-thin fa-calendar-xmark text-6xl text-slate-200"></i>
                </div>
                <h4 class="text-slate-800">{{ __('frontend.no_rooms_match') }}</h4>
                <p class="text-slate-500">{{ __('frontend.adjust_criteria') }}</p>
                <a href="{{ route('rooms.index') }}" class="button-1 mt-20">{{ __('frontend.view_all_rooms') }}</a>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Amenities -->
<section class="amenities section-padding bg-darkgray">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-4 col-md-12 mb-30">
                <div class="section-subtitle">{{ __('frontend.hotel_services') }}</div>
                <div class="section-title white">{{ __('frontend.amenities') }}</div>
                <p class="mb-25">{{ __('frontend.amenity_description') }}</p> 
                <a href="{{ route('services') }}" class="button-3">{{ __('frontend.all_amenities') }}</a>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-25">
                        <div class="item hover-box">
                            <div class="cont up">
                                <div class="icon"> <i class="fa-thin fa-wifi"></i> </div>
                                <div class="text">
                                    <h5>{{ __('frontend.free_wifi') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-25">
                        <div class="item hover-box">
                            <div class="cont up">
                                <div class="icon"> <i class="fa-thin fa-water-ladder"></i> </div>
                                <div class="text">
                                    <h5>{{ __('frontend.swimming_pool') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-25">
                        <div class="item hover-box">
                            <div class="cont up">
                                <div class="icon"> <i class="fa-thin fa-mug-saucer"></i> </div>
                                <div class="text">
                                    <h5>{{ __('frontend.breakfast') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
