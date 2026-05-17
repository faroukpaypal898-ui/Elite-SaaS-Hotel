@extends('layouts.frontend')

@section('title', 'Register - Rixos Luxury Hotel')

@push('styles')
<style>
    /* Autofill Fix */
    input:-webkit-autofill,
    input:-webkit-autofill:hover, 
    input:-webkit-autofill:focus, 
    input:-webkit-autofill:active{
        -webkit-box-shadow: 0 0 0 30px #1b1b1b inset !important;
        -webkit-text-fill-color: white !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    /* Luxury Glass Card */
    .luxury-auth-card {
        background: rgba(27, 27, 27, 0.85);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(203, 157, 85, 0.2);
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        padding: 50px 40px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }

    .luxury-auth-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #BD945A, transparent);
    }

    /* Professional Input Styling */
    .input-group-luxury {
        position: relative;
        margin-bottom: 25px;
    }

    .input-group-luxury i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #BD945A;
        font-size: 16px;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .input-group-luxury .form-control {
        padding-left: 50px !important;
        border: 1px solid rgba(255,255,255, 0.1) !important;
        background: rgba(255,255,255, 0.03) !important;
        border-radius: 12px !important;
        height: 55px !important;
        color: white !important;
        transition: all 0.3s ease !important;
    }

    .input-group-luxury .form-control:focus {
        border-color: #BD945A !important;
        background: rgba(189, 148, 90, 0.05) !important;
        box-shadow: 0 0 15px rgba(189, 148, 90, 0.15) !important;
    }

    /* Button Luxury */
    .btn-luxury {
        background: #BD945A;
        color: #fff;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: all 0.4s ease;
    }

    .btn-luxury:hover {
        background: #a67f4a;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        color: #fff;
    }

    .text-gold { color: #BD945A; }
    .text-gold:hover { color: #fff; }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="6" data-background="{{ asset('assets/frontend/img/banner/06.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle">Join Our Elite Club</div>
                <div class="title">Create Account</div>
            </div>
        </div>
    </div>
</section>

<!-- Register Section -->
<section class="section-padding bg-darkgray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-10">
                <div class="luxury-auth-card">
                    <div class="text-center mb-40">
                        <h2 class="white mb-10">New Registration</h2>
                        <p class="small text-muted">Begin your journey with Rixos Luxury Hotel</p>
                    </div>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="input-group-luxury">
                            <i class="fa-light fa-user"></i>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus placeholder="Full Name">
                            @error('name')
                                <span class="text-gold extra-small mt-2 d-block ml-10">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="input-group-luxury">
                            <i class="fa-light fa-envelope"></i>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Email Address">
                            @error('email')
                                <span class="text-gold extra-small mt-2 d-block ml-10">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- WhatsApp Phone -->
                        <div class="input-group-luxury">
                            <i class="fa-brands fa-whatsapp"></i>
                            <input type="text" name="whatsapp_phone" class="form-control @error('whatsapp_phone') is-invalid @enderror" value="{{ old('whatsapp_phone') }}" required placeholder="WhatsApp Number (e.g. +123456789)">
                            @error('whatsapp_phone')
                                <span class="text-gold extra-small mt-2 d-block ml-10">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="input-group-luxury">
                            <i class="fa-light fa-lock"></i>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password" placeholder="Password">
                            @error('password')
                                <span class="text-gold extra-small mt-2 d-block ml-10">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="input-group-luxury">
                            <i class="fa-light fa-shield-check"></i>
                            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Confirm Password">
                        </div>

                        <div class="text-center mt-30">
                            <button type="submit" class="btn-luxury w-100 mb-25">Join Now</button>
                            <p class="text-muted small">
                                Already a member? <a class="text-gold font-weight-bold" href="{{ route('login') }}">Sign In</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
