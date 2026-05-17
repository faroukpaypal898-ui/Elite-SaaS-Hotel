@extends('layouts.frontend')

@section('title', 'Login - Rixos Luxury Hotel')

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

    .input-group-luxury .form-control:focus + i {
        color: #fff;
        text-shadow: 0 0 5px #BD945A;
    }

    /* Shimmer Button Effect */
    .btn-luxury {
        background: #BD945A;
        color: #fff;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .btn-luxury:hover {
        background: #a67f4a;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        color: #fff;
    }

    .btn-luxury::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255,255,255,0.1);
        transform: rotate(45deg);
        transition: 0.5s;
        pointer-events: none;
    }

    .btn-luxury:hover::after {
        left: 120%;
    }

    .text-gold { color: #BD945A; }
    .text-gold:hover { color: #fff; }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<section class="banner-header valign bg-img bg-fixed" data-overlay-dark="6">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="subtitle">{{ $platform_branding['platform_site_name'] ?? 'Elite SaaS' }} Experience</div>
                <div class="title">Welcome Back</div>
            </div>
        </div>
    </div>
</section>

<!-- Login Section -->
<section class="section-padding bg-darkgray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-9">
                <div class="luxury-auth-card">
                    <div class="text-center mb-40">
                        <h2 class="white mb-10">Sign In</h2>
                        <p class="small text-muted">Enter your credentials to access your account</p>
                    </div>
                    
                    @if (session('status'))
                        <div class="mb-4 text-gold small text-center animate-box">
                            <i class="fa-light fa-circle-check mr-2"></i> {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="input-group-luxury">
                            <i class="fa-light fa-envelope"></i>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="Email Address">
                            @error('email')
                                <span class="text-gold extra-small mt-2 d-block ml-10">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="input-group-luxury">
                            <i class="fa-light fa-lock"></i>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="Password">
                            @error('password')
                                <span class="text-gold extra-small mt-2 d-block ml-10">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="row mb-30 align-items-center">
                            <div class="col-6">
                                <div class="form-check d-flex align-items-center p-0">
                                    <input class="form-check-input bg-transparent border-secondary" type="checkbox" name="remember" id="remember_me" style="width: 18px; height: 18px; margin: 0;">
                                    <label class="text-white small mb-0 ml-10" for="remember_me">
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                @if (Route::has('password.request'))
                                    <a class="text-muted small text-gold-hover" href="{{ route('password.request') }}">
                                        Forgot?
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn-luxury w-100 mb-25">Access Dashboard</button>
                            <p class="text-muted small">
                                New to Rixos? <a class="text-gold font-weight-bold" href="{{ route('register') }}">Create Account</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
