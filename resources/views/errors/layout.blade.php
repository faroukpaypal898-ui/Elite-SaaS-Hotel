<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name', 'Elite Hotel SaaS') }}</title>
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Urbanist:wght@300;400;500;600;700&display=swap">
    
    <style>
        @php
            $tenant = app()->bound('tenant') ? app('tenant') : null;
            $primaryColor = $tenant->primary_color ?? '#BD945A';
        @endphp

        :root {
            --primary-color: {{ $primaryColor }};
            --bg-dark: #050505;
            --font-heading: 'Gilda Display', serif;
            --font-body: 'Urbanist', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: var(--font-body);
            background-color: var(--bg-dark);
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-image: radial-gradient(circle at center, #111 0%, #050505 100%);
        }

        .error-wrapper {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .error-container {
            max-width: 650px;
            width: 90%;
            margin: 0 auto;
            padding: 70px 50px;
            background: rgba(10, 10, 10, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(189, 148, 90, 0.1);
            border-radius: 40px;
            box-shadow: 0 40px 100px -20px rgba(0,0,0,0.8);
            animation: containerReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes containerReveal {
            from { opacity: 0; transform: scale(0.9) translateY(30px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .error-code {
            font-family: var(--font-heading);
            font-size: 150px;
            font-weight: 700;
            line-height: 0.8;
            margin: 0 0 30px;
            letter-spacing: -5px;
            background: linear-gradient(180deg, var(--primary-color) 0%, #7d623b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0.9;
        }

        .error-content h1 {
            font-family: var(--font-heading);
            font-size: 42px;
            margin-bottom: 20px;
            color: #fff;
            letter-spacing: 1px;
            font-weight: 400;
        }

        .error-content p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 19px;
            line-height: 1.8;
            margin-bottom: 45px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .accent-line {
            width: 60px;
            height: 1px;
            background: var(--primary-color);
            margin: 0 auto 40px;
            opacity: 0.5;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            padding: 18px 45px;
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .btn-action:hover {
            background: var(--primary-color);
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(189, 148, 90, 0.2);
        }

        .logo-box {
            margin-bottom: 40px;
        }

        .logo-box img {
            max-height: 70px;
            width: auto;
        }

        /* Decorative elements */
        .decor-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--primary-color);
            filter: blur(150px);
            opacity: 0.05;
            z-index: -1;
        }

        .decor-1 { top: -100px; right: -100px; }
        .decor-2 { bottom: -100px; left: -100px; }

        /* RTL specific adjustments */
        [dir="rtl"] .error-code {
            letter-spacing: 0;
        }
        [dir="rtl"] .btn-action {
            letter-spacing: 1px;
            font-family: 'Urbanist', sans-serif;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="error-wrapper">
        <div class="decor-circle decor-1"></div>
        <div class="decor-circle decor-2"></div>
        
        <div class="error-container">
            <div class="logo-box">
                @php
                    $logo = $tenant && $tenant->logo ? asset('storage/' . $tenant->logo) : asset('assets/frontend/img/logo.png');
                @endphp
                <img src="{{ $logo }}" alt="Logo">
            </div>
            
            <div class="error-code">@yield('code')</div>
            
            <div class="error-content">
                <div class="accent-line"></div>
                <h1>@yield('title')</h1>
                <p>@yield('message')</p>
                
                <a href="{{ url('/') }}" class="btn-action">
                    {{ __('Return to Sanctuary') }}
                </a>
            </div>
        </div>
    </div>
</body>
</html>
