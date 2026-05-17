@extends('layouts.frontend')

@section('title', $room->name . ' - ' . ($settings['site_name'] ?? 'Rixos'))

@section('content')
<!-- Header Banner -->
<section class="banner-header full-height valign bg-img" data-overlay-dark="5" data-background="{{ $room->main_image ? asset('storage/'.$room->main_image) : asset('assets/frontend/img/rooms/02.jpg') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-12 text-center">
                <h5>{{ $settings['site_name'] ?? 'Rixos' }}</h5>
                <h1>{{ $room->name }}</h1>
                <div class="details"> 
                    <span><i class="fa-thin fa-expand"></i> {{ $room->variants->count() }} {{ __('frontend.variants_available') }}</span>
                    <span><i class="fa-thin fa-user-group"></i> {{ __('frontend.up_to') }} {{ $room->variants->max('capacity_adults') }} {{ __('frontend.guests_label') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Room Details -->
<section class="page-details section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12 mb-30">
                @if($room->images->count() > 0)
                <div class="row mb-50">
                    <div class="col-md-12">
                        <div class="section-subtitle">{{ __('frontend.visual_experience') }}</div>
                        <div class="section-title">{{ __('frontend.gallery') }}</div>
                        <div class="row">
                            @foreach($room->images as $image)
                            <div class="col-md-4 col-6 mb-20">
                                <div class="gallery-item rounded-xl overflow-hidden shadow-sm border border-slate-100 hover:shadow-lg transition duration-500">
                                    <img src="{{ asset('storage/'.$image->image_path) }}" class="img-fluid w-100 h-40 object-cover" alt="Gallery Image">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <div class="row mb-30">
                    <div class="col-md-12">
                        <div class="section-subtitle">{{ __('frontend.room_overview') }}</div>
                        <div class="section-title">{{ $room->name }}</div>
                        <p>{{ $room->description }}</p>
                    </div>
                </div>
                
                <!-- Variants Table/List -->
                <div class="row mb-30">
                    <div class="col-md-12">
                        <h5>{{ __('frontend.available_configurations') }}</h5>
                        <div class="table-responsive bg-darkgray p-4 rounded mt-20">
                            <table class="table text-white mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('frontend.variant') }}</th>
                                        <th>{{ __('frontend.capacity') }}</th>
                                        <th>{{ __('frontend.price_label') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($room->variants as $variant)
                                    <tr>
                                        <td>{{ $variant->name }}</td>
                                        <td>{{ $variant->capacity_adults }} {{ __('frontend.adults') }}, {{ $variant->capacity_children }} {{ __('frontend.child') }}</td>
                                        <td class="text-warning font-weight-bold">${{ number_format($variant->price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-30">
                        <h5>{{ __('frontend.check_in') }}</h5>
                        <ul class="list-unstyled page-list">
                            <li><i class="fa-solid fa-check text-warning mr-2"></i> {{ __('frontend.checkin_policy') }}</li>
                            <li><i class="fa-solid fa-check text-warning mr-2"></i> {{ __('frontend.early_checkin_availability') }}</li>
                        </ul>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-30">
                        <h5>{{ __('frontend.check_out') }}</h5>
                        <ul class="list-unstyled page-list mb-30">
                            <li><i class="fa-solid fa-check text-warning mr-2"></i> {{ __('frontend.checkout_policy') }}</li>
                            <li><i class="fa-solid fa-check text-warning mr-2"></i> {{ __('frontend.express_checkout') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Booking Sidebar -->
            <div class="col-lg-4 offset-lg-1 col-md-12">
                <div class="booking-sidebar">
                    <div class="form2-sidebar">
                        <form action="{{ route('booking.checkout') }}" method="GET" class="form2">
                            <div class="head">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>{{ __('frontend.reserve_your_stay') }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="cont">
                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <label class="text-white small mb-1">{{ __('frontend.checkin_date') }}</label>
                                        <input type="date" name="check_in" class="form-control bg-transparent text-white border-secondary" required>
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label class="text-white small mb-1">{{ __('frontend.checkout_date') }}</label>
                                        <input type="date" name="check_out" class="form-control bg-transparent text-white border-secondary" required>
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label class="text-white small mb-1">{{ __('frontend.select_configuration') }} 1 <span class="text-warning">*</span></label>
                                        <select name="room_variant_ids[]" class="form-control bg-transparent text-white" style="border: 1px solid rgba(255,255,255,0.1); height: 50px; background-color: #222 !important;" required>
                                            <option value="" disabled selected>{{ __('common.select') }}...</option>
                                            @foreach($room->variants as $variant)
                                            <option value="{{ $variant->id }}">{{ $variant->name }} (${{ $variant->price }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group mt-2">
                                        <label class="text-white small mb-1">{{ __('frontend.select_configuration') }} 2 ({{ __('common.optional') }})</label>
                                        <select name="room_variant_ids[]" class="form-control bg-transparent text-white" style="border: 1px solid rgba(255,255,255,0.1); height: 50px; background-color: #222 !important;">
                                            <option value="">{{ __('common.none') }}</option>
                                            @foreach($room->variants as $variant)
                                            <option value="{{ $variant->id }}">{{ $variant->name }} (${{ $variant->price }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 form-group mt-2">
                                        <label class="text-white small mb-1">{{ __('frontend.select_configuration') }} 3 ({{ __('common.optional') }})</label>
                                        <select name="room_variant_ids[]" class="form-control bg-transparent text-white" style="border: 1px solid rgba(255,255,255,0.1); height: 50px; background-color: #222 !important;">
                                            <option value="">{{ __('common.none') }}</option>
                                            @foreach($room->variants as $variant)
                                            <option value="{{ $variant->id }}">{{ $variant->name }} (${{ $variant->price }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 mt-20">
                                        <button type="submit" class="button-3 w-100"><i class="fa-solid fa-calendar-check mt-2"></i> {{ __('frontend.continue_checkout') }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <p class="text-center mt-20 text-muted small">{{ __('frontend.not_charged_yet') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
