<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Guest Portal | {{ $hotel->name }}</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4f46e5">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #64748b;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --safe-area-bottom: env(safe-area-inset-bottom, 0px);
        }
        
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding-bottom: calc(70px + var(--safe-area-bottom));
            line-height: 1.5;
        }

        .header {
            background: #fff;
            padding: 1.5rem 1rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .header img { height: 40px; }
        
        .container { padding: 1rem; max-width: 600px; margin: 0 auto; }

        .card {
            background: var(--bg-card);
            border-radius: 1.25rem;
            padding: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            margin-bottom: 1.25rem;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-primary:active { transform: scale(0.98); background: var(--primary-dark); }

        .nav-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0 calc(0.75rem + var(--safe-area-bottom));
            border-top: 1px solid #e2e8f0;
            z-index: 100;
        }
        .nav-item {
            text-decoration: none;
            color: var(--secondary);
            font-size: 0.75rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }
        .nav-item.active { color: var(--primary); font-weight: 600; }
        .nav-item i { font-size: 1.25rem; }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active { background: #dcfce7; color: #166534; }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .animate-up { animation: slideUp 0.4s ease-out; }
    </style>
</head>
<body>
    <header class="header">
        @if($hotel->logo)
            <img src="{{ Storage::url($hotel->logo) }}" alt="{{ $hotel->name }}">
        @else
            <h1 style="margin:0; font-size: 1.25rem;">{{ $hotel->name }}</h1>
        @endif
    </header>

    <div class="container">
        @yield('content')
    </div>

    <nav class="nav-bottom">
        <a href="{{ route('guest.dashboard', $session->token) }}" class="nav-item {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house-chimney"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('guest.menu', $session->token) }}" class="nav-item {{ request()->routeIs('guest.menu') ? 'active' : '' }}">
            <i class="fa-solid fa-utensils"></i>
            <span>Dining</span>
        </a>
        <a href="{{ route('guest.chat.messages', $session->token) }}" class="nav-item">
            <i class="fa-solid fa-comment-dots"></i>
            <span>Chat</span>
        </a>
        <a href="#" class="nav-item">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <span>Bill</span>
        </a>
    </nav>

    @if(session('success'))
        <div style="position:fixed; top: 80px; left: 50%; transform: translateX(-50%); background: #10b981; color: white; padding: 0.75rem 1.5rem; border-radius: 2rem; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            {{ session('success') }}
        </div>
    @endif

    <!-- Cookie Consent -->
    <div id="cookie-consent" class="hidden" style="position:fixed; bottom: 80px; left: 1rem; right: 1rem; background: #1e293b; color: white; padding: 1.25rem; border-radius: 1.25rem; z-index: 1000; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <p style="font-size: 0.75rem; margin-bottom: 1rem; opacity: 0.9;">We use cookies to improve your experience. By continuing, you agree to our <a href="#" style="color: #818cf8; font-weight: 700;">Privacy Policy</a>.</p>
        <div style="display: flex; gap: 0.5rem;">
            <button onclick="acceptCookies()" style="flex: 1; background: #4f46e5; border: none; color: white; padding: 0.5rem; border-radius: 0.75rem; font-size: 0.75rem; font-weight: 700;">Accept All</button>
            <button onclick="document.getElementById('cookie-consent').classList.add('hidden')" style="flex: 1; background: rgba(255,255,255,0.1); border: none; color: white; padding: 0.5rem; border-radius: 0.75rem; font-size: 0.75rem;">Strictly Necessary</button>
        </div>
    </div>

    <script>
        if (!localStorage.getItem('cookies_accepted')) {
            document.getElementById('cookie-consent').classList.remove('hidden');
        }
        function acceptCookies() {
            localStorage.setItem('cookies_accepted', 'true');
            document.getElementById('cookie-consent').classList.add('hidden');
        }
    </script>
</body>
</html>
