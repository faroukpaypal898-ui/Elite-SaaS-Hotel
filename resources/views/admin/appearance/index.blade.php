@extends('admin.layouts.app')

@section('title', __('admin.appearance_settings'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">{{ __('admin.appearance_settings') }}</h4>
                <div class="page-title-right">
                    <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" target="_blank" class="btn btn-soft-primary">
                        <i class="ri-external-link-line align-bottom me-1"></i> {{ __('admin.view_live_site') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.appearance.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            <!-- Theme Selection -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('admin.select_guest_theme') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($themes as $key => $theme)
                            <div class="col-md-4">
                                <div class="card border {{ $activeTheme == $key ? 'border-primary' : 'border-light' }} shadow-none">
                                    <div class="position-relative">
                                        <img src="{{ GuestTheme::previewImage($key) }}" class="card-img-top img-fluid" alt="{{ $theme['name'] }}">
                                        @if($activeTheme == $key)
                                        <div class="position-absolute top-0 end-0 p-2">
                                            <span class="badge bg-primary">{{ __('admin.active') }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $theme['name'] }}</h5>
                                        <p class="card-text text-muted small">{{ $theme['description'] }}</p>
                                        <div class="form-check card-radio">
                                            <input id="theme_{{ $key }}" name="theme_name" type="radio" value="{{ $key }}" class="form-check-input" {{ $activeTheme == $key ? 'checked' : '' }}>
                                            <label class="form-check-label" for="theme_{{ $key }}">
                                                {{ __('admin.select_this_theme') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branding & Colors -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('admin.branding_colors') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('admin.primary_color') }}</label>
                                <div class="input-group">
                                    <input type="color" name="primary_color" class="form-control form-control-color w-25" value="{{ $branch ? $branch->primary_color : $hotel->primary_color }}" title="Choose your color">
                                    <input type="text" class="form-control" value="{{ $branch ? $branch->primary_color : $hotel->primary_color }}" readonly>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label">{{ __('admin.description') }}</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="{{ __('admin.short_description_placeholder') }}">{{ $branch ? $branch->description : $hotel->description }}</textarea>
                                <small class="text-muted">{{ __('admin.description_help_text') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('admin.logo_assets') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4 text-center">
                            <label class="form-label d-block text-start">{{ __('admin.hotel_logo') }}</label>
                            @php $logo = $branch ? $branch->logo : $hotel->logo; @endphp
                            <div class="avatar-xl mx-auto mb-3 bg-light p-1 rounded">
                                <img src="{{ $logo ? asset('storage/'.$logo) : asset('assets/images/logo-sm.png') }}" alt="Logo" class="img-fluid d-block h-100 object-fit-contain">
                            </div>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-0">
                            <label class="form-label">{{ __('admin.cover_image') }}</label>
                            @php $cover = $branch ? $branch->cover_image : $hotel->cover_image; @endphp
                            @if($cover)
                            <img src="{{ asset('storage/'.$cover) }}" class="img-fluid rounded mb-2 border" alt="Cover">
                            @endif
                            <input type="file" name="cover_image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="text-end mb-4">
                    <button type="submit" class="btn btn-success w-lg">{{ __('admin.save_appearance') }}</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
