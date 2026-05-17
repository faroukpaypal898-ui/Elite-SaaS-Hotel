<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - @yield('title', 'Hotel Rixos')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- Tailwind Configuration -->
    <!-- Toastr for Real-time alerts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: 'var(--primary-color, #4f46e5)',
                            hover: 'var(--primary-hover, #4338ca)',
                        },
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            border: '#334155'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary-color: {{ $current_hotel->primary_color ?? '#4f46e5' }};
        }
        @import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Urbanist', sans-serif; }
        .content-wrapper { min-height: 500px; }
        table { width: 100%; border-collapse: collapse; }
        [x-cloak] { display: none !important; }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
        .sidebar-scroll { scrollbar-width: thin; scrollbar-color: #334155 transparent; }

        /* ================================================
           RTL GLOBAL FIXES
           ================================================ */
        [dir="rtl"] body,
        [dir="rtl"] { font-family: 'Tajawal', 'Cairo', 'Urbanist', sans-serif; }

        [dir="rtl"] .space-x-1 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-2 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-3 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-4 > :not([hidden]) ~ :not([hidden]) { --tw-space-x-reverse: 1; }

        [dir="rtl"] .mr-1 { margin-right:0!important;margin-left:.25rem!important; }
        [dir="rtl"] .mr-2 { margin-right:0!important;margin-left:.5rem!important; }
        [dir="rtl"] .mr-3 { margin-right:0!important;margin-left:.75rem!important; }
        [dir="rtl"] .ml-1 { margin-left:0!important;margin-right:.25rem!important; }
        [dir="rtl"] .ml-2 { margin-left:0!important;margin-right:.5rem!important; }
        [dir="rtl"] .ml-4 { margin-left:0!important;margin-right:1rem!important; }
        [dir="rtl"] .pl-4 { padding-left:0!important;padding-right:1rem!important; }
        [dir="rtl"] .pr-4 { padding-right:0!important;padding-left:1rem!important; }

        [dir="rtl"] .text-left  { text-align: right !important; }
        [dir="rtl"] .text-right { text-align: left  !important; }
        [dir="rtl"] th, [dir="rtl"] td { text-align: right; }

        [dir="rtl"] .border-l-4 { border-left-width:0!important;border-right-width:4px!important;border-radius:0 .5rem .5rem 0!important; }
        [dir="rtl"] .ltr\:right-0 { right:auto!important;left:0!important; }
        [dir="rtl"] .absolute.right-0.w-80 { right:0!important;left:auto!important; }

        [dir="rtl"] input:not([type="checkbox"]):not([type="radio"]):not([type="color"]),
        [dir="rtl"] textarea, [dir="rtl"] select { text-align:right;direction:rtl; }
        [dir="rtl"] label { text-align:right; }
        [dir="rtl"] .fa-arrow-left,
        [dir="rtl"] .fa-arrow-right,
        [dir="rtl"] .fa-chevron-left,
        [dir="rtl"] .fa-chevron-right,
        [dir="rtl"] .fa-angle-left,
        [dir="rtl"] .fa-angle-right { display:inline-block;transform:scaleX(-1); }
        [dir="rtl"] nav[aria-label] { direction:rtl; }
    </style>
    @if(in_array(app()->getLocale(), ['ar']))
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endif
    @stack('styles')
</head>
<body 
    x-data="{ 
        darkMode: localStorage.getItem('theme') === 'dark',
        toggleTheme() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
        }
    }" 
    :class="{ 'dark': darkMode }"
    class="bg-gray-50 dark:bg-slate-900 transition-colors duration-300"
>
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 flex flex-col">
            <div class="p-6">
                @if(isset($platform_branding['platform_logo']) && $platform_branding['platform_logo'])
                    <img src="{{ $platform_branding['platform_logo'] }}" class="h-10 w-auto mb-3" alt="Platform Logo">
                @endif
                <h2 class="text-xl font-bold tracking-wider uppercase truncate">{{ $platform_branding['platform_site_name'] ?? 'Elite SaaS' }}</h2>
                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-widest font-bold">{{ __('nav.network_controller') }}</p>
            </div>
            <nav class="mt-6 px-4 space-y-2 flex-1 overflow-y-auto sidebar-scroll pb-10">

                
                {{-- Super Admin Section --}}
                @role('Super Admin')
                <div class="pt-4 mt-2 border-t border-slate-800">
                    <p class="px-3 text-[10px] font-bold tracking-widest text-slate-500 uppercase mb-2">{{ __('nav.network_admin') }}</p>
                    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-gauge-high w-5"></i>
                        <span>{{ __('nav.dashboard') }}</span>
                    </a>
                    <a href="{{ route('superadmin.hotels.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.hotels.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-city w-5"></i>
                        <span>{{ __('nav.manage_hotels') }}</span>
                    </a>
                    <a href="{{ route('superadmin.plans.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.plans.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-layer-group w-5"></i>
                        <span>{{ __('nav.subscription_plans') }}</span>
                    </a>
                    <a href="{{ route('superadmin.analytics') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.analytics') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-chart-line w-5"></i>
                        <span>{{ __('nav.platform_analytics') }}</span>
                    </a>
                    <a href="{{ route('superadmin.payment-settings.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.payment-settings.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-credit-card w-5"></i>
                        <span>{{ __('nav.platform_payments') }}</span>
                    </a>
                    <a href="{{ route('superadmin.activity-log') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.activity-log') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-shield-halved w-5"></i>
                        <span>{{ __('nav.activity_audit') }}</span>
                    </a>
                    <a href="{{ route('superadmin.broadcasts.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.broadcasts.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-tower-broadcast w-5"></i>
                        <span>{{ __('nav.system_broadcasts') }}</span>
                    </a>
                    <a href="{{ route('superadmin.billing.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.billing.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-file-invoice-dollar w-5"></i>
                        <span>{{ __('nav.platform_billing') }}</span>
                    </a>
                    <a href="{{ route('superadmin.settings.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.settings.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-gears w-5"></i>
                        <span>{{ __('nav.branding_settings') }}</span>
                    </a>
                    <a href="{{ route('superadmin.support.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.support.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-headset w-5"></i>
                        <span>{{ __('nav.support_requests') }}</span>
                    </a>
                    <a href="{{ route('superadmin.knowledge-base.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.knowledge-base.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-book w-5"></i>
                        <span>{{ __('nav.knowledge_base') }}</span>
                    </a>
                    <a href="{{ route('superadmin.themes.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.themes.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-palette w-5"></i>
                        <span>{{ __('nav.theme_library') }}</span>
                    </a>
                    <a href="{{ route('superadmin.system-health') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.system-health') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-heart-pulse w-5"></i>
                        <span>{{ __('nav.system_health') }}</span>
                    </a>
                </div>
                @endrole
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-auto">
            <header class="bg-white dark:bg-slate-800 border-b dark:border-slate-700 p-4 flex justify-between items-center shadow-sm transition-colors z-30">
                <h1 class="text-xl font-semibold text-slate-800 dark:text-white">@yield('page_title')</h1>
                <div class="flex items-center gap-3">
                    <!-- Language Switcher -->
                    <div x-data="{ langOpen: false }" class="relative">
                        <button @click="langOpen = !langOpen" class="flex items-center gap-2 p-2 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600 transition">
                            <i class="fa-solid fa-globe"></i>
                            <span class="text-sm font-medium uppercase">{{ app()->getLocale() }}</span>
                        </button>
                        <div x-show="langOpen" @click.away="langOpen = false" x-transition class="absolute ltr:right-0 rtl:left-0 mt-2 w-32 bg-white dark:bg-slate-800 rounded-lg shadow-xl z-50 border border-slate-100 dark:border-slate-700 overflow-hidden" style="display: none;">
                            <form action="{{ route('locale.switch') }}" method="POST">
                                @csrf
                                <button type="submit" name="locale" value="en" class="w-full text-left rtl:text-right px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition flex items-center gap-2">
                                    <span class="w-4 text-center">🇺🇸</span> EN
                                </button>
                                <button type="submit" name="locale" value="ar" class="w-full text-left rtl:text-right px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition flex items-center gap-2">
                                    <span class="w-4 text-center">🇸🇦</span> AR
                                </button>
                                <button type="submit" name="locale" value="fr" class="w-full text-left rtl:text-right px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition flex items-center gap-2">
                                    <span class="w-4 text-center">🇫🇷</span> FR
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="relative p-2 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600 transition">
                            <i class="fa-solid fa-bell"></i>
                            <span id="notification-badge" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-500 border-2 border-white dark:border-slate-800 rounded-full" style="display: {{ auth()->user()->unreadNotifications->count() > 0 ? 'inline-flex' : 'none' }};">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition.opacity class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-xl shadow-xl z-50 border border-slate-100 dark:border-slate-700 overflow-hidden" style="display: none;">
                            <div class="p-3 border-b dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-900/50">
                                <h3 class="font-bold text-slate-800 dark:text-white text-sm">Notifications</h3>
                                <a href="{{ route('superadmin.notifications.index') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline font-medium">View All</a>
                            </div>
                            <div id="notification-list" class="max-h-80 overflow-y-auto">
                                @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                <div class="px-4 py-3 border-b dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition border-notification">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-semibold text-slate-800 dark:text-white truncate">{{ $notification->data['title'] ?? 'Alert' }}</h4>
                                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 line-clamp-2 leading-relaxed">{{ $notification->data['message'] ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex justify-between items-center">
                                        <span class="text-[10px] text-slate-400 font-medium"><i class="fa-regular fa-clock ltr:mr-1 rtl:ml-1"></i>{{ $notification->created_at->diffForHumans() }}</span>
                                        <form action="{{ route('superadmin.notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[11px] text-indigo-600 dark:text-indigo-400 hover:underline font-medium">Mark as read</button>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                <div class="p-6 text-center text-slate-500 dark:text-slate-400 text-sm flex flex-col items-center">
                                    <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-2">
                                        <i class="fa-regular fa-bell-slash text-xl text-slate-400"></i>
                                    </div>
                                    <p>No new notifications</p>
                                </div>
                                @endforelse
                            </div>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <div class="p-2 bg-slate-50 dark:bg-slate-900/50 border-t dark:border-slate-700 text-center">
                                <form action="{{ route('superadmin.notifications.read-all') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition font-medium w-full py-1">Mark all as read</button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Theme Toggle -->
                    <button @click="toggleTheme()" class="p-2 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600 transition">
                        <i x-show="!darkMode" class="fa-solid fa-moon"></i>
                        <i x-show="darkMode" class="fa-solid fa-sun" x-cloak></i>
                    </button>
                    
                    <span class="text-sm text-slate-600 dark:text-slate-400">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 transition">
                            <i class="fa-solid fa-power-off"></i>
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-6 flex-1">
                @if(session('success'))
                    <div class="bg-emerald-100 dark:bg-emerald-900/30 border-l-4 border-emerald-500 text-emerald-700 dark:text-emerald-400 p-4 mb-6 shadow-sm rounded-r-lg" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="content-wrapper">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
    
    <script>
        // Polling Strategy for Notifications (Option B - Windows/XAMPP Dev Environment)
        let lastCount = {{ auth()->user()->unreadNotifications->count() }};
        
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "10000"
        };

        function pollNotifications() {
            $.ajax({
                url: "{{ route('superadmin.notifications.poll') }}",
                method: "GET",
                success: function(data) {
                    if (data.unread_count > lastCount) {
                        // We have new notifications!
                        let newOnes = data.unread_count - lastCount;
                        
                        // Show Toasts for the most recent unread ones
                        data.notifications.slice(0, newOnes).forEach(notif => {
                            toastr.info(notif.data.message || 'New booking received!', 'New Event');
                        });

                        // Update Badge
                        let badge = $('#notification-badge');
                        badge.find('span.relative').text(data.unread_count);
                        badge.show();

                        // Refresh Dropdown List (Simpler to just clear and re-add for take(5))
                        let list = $('#notification-list');
                        list.empty();
                        
                        if (data.notifications.length > 0) {
                            data.notifications.forEach(notif => {
                                list.append(`
                                    <a href="{{ route('superadmin.notifications.index') }}" class="block p-4 border-b dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                        <div class="flex gap-3">
                                            <div class="w-8 h-8 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex flex-shrink-0 items-center justify-center">
                                                <i class="fa-solid fa-info text-xs"></i>
                                            </div>
                                            <div>
                                                <p class="text-xs text-slate-800 dark:text-white font-semibold mb-1 line-clamp-2">${notif.data.message || 'New Notification'}</p>
                                                <span class="text-[10px] text-slate-400">${notif.created_at}</span>
                                            </div>
                                        </div>
                                    </a>
                                `);
                            });
                        }
                    } else if (data.unread_count == 0) {
                        $('#notification-badge').hide();
                    } else {
                        // Count decreased or same, just update badge text in case they marked some as read in another tab
                        $('#notification-badge span.relative').text(data.unread_count);
                    }
                    
                    lastCount = data.unread_count;
                }
            });
        }

        // Run every 15 seconds
        setInterval(pollNotifications, 15000);
    </script>
</body>
</html>
