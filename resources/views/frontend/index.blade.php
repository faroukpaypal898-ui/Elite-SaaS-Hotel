@extends('layouts.frontend')

@section('content')
<!-- Parallax Image Header -->
<section class="parallax-header valign bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/rooms/01.jpg') }}">
    <div class="container">
        <div class="row justify-content-center align-items-center mb-30">
            <div class="col-lg-7 col-md-12">
                <h5>{{ $current_hotel->name ?? 'Rixos Luxury Hotel' }}</h5>
                <h1>{{ __('frontend.hero_subtitle') }}</h1>
                <a href="#rooms" class="button-2">{{ __('frontend.rooms_suites') }}</a>
            </div>
            <div class="col-lg-5 col-md-12 text-end rotatex">
                <a href="https://youtu.be/hG7Ok0HvDcU" data-lity="video" class="rotate-box vid">
                    <div class="rotate-circle rotate-text">
                        <svg class="textcircle" viewBox="0 0 500 500">
                            <defs>
                                <path id="textcircle" d="M250,400 a150,150 0 0,1 0,-300a150,150 0 0,1 0,300Z"> </path>
                            </defs>
                            <text>
                                <textPath xlink:href="#textcircle" textLength="900"> Rixos Luxury Resort Hotel </textPath>
                            </text>
                        </svg>
                    </div> <span class="icon"> <i class="fas fa-play"></i> </span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Branches (Task 1.6) -->
@if(isset($branches) && $branches->count() > 0 && !current_branch())
<section class="section-padding bg-light">
    <div class="container">
        <div class="row mb-30 align-items-center">
            <div class="col-md-8 text-left">
                <div class="section-subtitle" style="color: var(--primary-color);">{{ __('frontend.our_locations') }}</div>
                <div class="section-title mb-0">{{ __('frontend.explore_branches') }}</div>
            </div>
            <div class="col-md-4 text-right">
                <p>{{ __('frontend.branches_description') }}</p>
            </div>
        </div>
        <div class="row">
            @foreach($branches as $branch)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm" style="transition: all 0.3s ease;">
                    <img src="{{ $branch->cover_image ? asset('storage/'.$branch->cover_image) : asset('assets/frontend/img/slider/1.jpg') }}" class="card-img-top" alt="{{ $branch->name }}" style="height: 250px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                    <div class="card-body p-4 bg-white" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                        <h4 class="card-title mb-2">{{ $branch->name }}</h4>
                        <p class="text-muted small mb-3">
                            <i class="fa-solid fa-location-dot mr-1" style="color: var(--primary-color);"></i> {{ $branch->city ?? 'Location' }}
                        </p>
                        <p class="card-text mb-4" style="color: #666; font-size: 14px;">{{ Str::limit($branch->description ?? 'Experience world-class luxury and comfort at our '.$branch->name.' branch.', 100) }}</p>
                        <a href="{{ route('branch.home', ['branch' => $branch->slug]) }}" class="button-1 w-100 text-center d-block" style="padding: 10px; width: 100%;">
                            {{ __('frontend.visit_branch') }} <i class="fa-solid fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Rooms 1 -->
<section id="rooms" class="rooms1 section-padding bg-darkgray">
    <div class="container">
        <div class="row mb-30 align-items-center">
            <div class="col-md-5 text-left">
                <div class="section-subtitle">{{ __('frontend.luxury_resort_hotel') }}</div>
                <div class="section-title white mb-0">{{ __('frontend.rooms_suites') }}</div>
            </div>
            <div class="col-md-5">
                <p>{{ __('frontend.home_description') }}</p>
            </div>
            <div class="col-md-2 d-flex justify-content-center justify-content-lg-end">
                <div class="my-owl-nav"> <span class="my-prev-button">
                        <i class="fa-light fa-angle-left" aria-hidden="true"></i>
                    </span> <span class="my-next-button">
                        <i class="fa-light fa-angle-right" aria-hidden="true"></i>
                    </span> </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme">
                    @forelse($rooms as $room)
                    <div class="item mt-20">
                        <div class="img"> 
                            <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/a.jpg') }}" alt="{{ $room->name }}">
                        </div>
                        <div class="wrap">
                            <div class="cont">
                                <div class="price">{{ __('frontend.from') }} ${{ $room->variants->min('price') ?? '0' }} <span>/ {{ __('frontend.night') ?? 'night' }}</span></div>
                                <h3><a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a></h3>
                                <div class="details"> 
                                    <span><i class="fa-thin fa-bed-front"></i>{{ $room->variants->count() }} {{ __('frontend.variants') }}</span> 
                                </div>
                            </div>
                            <div class="arrow"> <a href="{{ route('rooms.show', $room) }}"><span class="fa-regular fa-arrow-right"></span></a> </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center">
                        <p class="text-white">{{ __('frontend.no_rooms_available') }}</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking Search -->
<section class="section-padding bg-img bg-fixed" data-overlay-dark="5" data-background="{{ asset('assets/frontend/img/rooms/01.jpg') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center mb-20">
                <div class="section-subtitle">{{ __('frontend.hotel_experience') }}</div>
                <div class="section-title white">{{ __('frontend.booking_form') }}</div>
            </div>
        </div>
        <div class="booking-inner clearfix">
            <form action="{{ route('rooms.index') }}" method="GET" class="form1 clearfix">
                <div class="col1 c1">
                    <div class="input1_wrapper border-l border-b border-t border-r">
                        <label>{{ __('frontend.check_in') }}</label>
                        <div class="input1_inner">
                            <input type="text" name="check_in" class="form-control input datepicker" placeholder="{{ __('frontend.check_in') }}" value="{{ request('check_in') }}">
                        </div>
                    </div>
                </div>
                <div class="col1 c2">
                    <div class="input1_wrapper border-l border-b border-t border-r">
                        <label>{{ __('frontend.check_out') }}</label>
                        <div class="input1_inner">
                            <input type="text" name="check_out" class="form-control input datepicker" placeholder="{{ __('frontend.check_out') }}" value="{{ request('check_out') }}">
                        </div>
                    </div>
                </div>
                <div class="col2 c3">
                    <div class="select1_wrapper border-l border-b border-t border-r">
                        <label>{{ __('frontend.adults') }}</label>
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
                    <div class="select1_wrapper border-l border-b border-t border-r">
                        <label>{{ __('frontend.children') }}</label>
                        <div class="select1_inner">
                            <select name="children" class="select2 select" style="width: 100%">
                                <option value="0" {{ request('children') == '0' ? 'selected' : '' }}>{{ __('frontend.children') }}</option>
                                <option value="1" {{ request('children') == '1' ? 'selected' : '' }}>1 {{ __('frontend.child') }}</option>
                                <option value="2" {{ request('children') == '2' ? 'selected' : '' }}>2 {{ __('frontend.children') }}</option>
                                <option value="3" {{ request('children') == '3' ? 'selected' : '' }}>3 {{ __('frontend.children') }}</option>
                                <option value="4" {{ request('children') == '4' ? 'selected' : '' }}>4 {{ __('frontend.children') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col2 c5">
                    <div class="select1_wrapper border-l border-b border-t border-r">
                        <label>{{ __('frontend.location_branch') }}</label>
                        <div class="select1_inner">
                            <select name="branch_id" class="select2 select" style="width: 100%">
                                <option value="">{{ __('frontend.all_branches') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col3 c6">
                    <button type="submit" class="btn-form1-submit">{{ __('frontend.check_now') }}</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
