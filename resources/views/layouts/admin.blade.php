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
        @php
            $selectedTheme = isset($current_hotel) && $current_hotel->theme_name 
                ? \App\Models\Theme::where('slug', $current_hotel->theme_name)->sharedLock()->first() 
                : null;
            
            $pColor = $current_hotel->primary_color ?? ($selectedTheme->primary_color ?? '#4f46e5');
            $sColor = $selectedTheme->sidebar_color ?? '#0f172a';
            $fFamily = $selectedTheme->font_family ?? 'Urbanist';
        @endphp
        :root {
            --primary-color: {{ $pColor }};
            --sidebar-color: {{ $sColor }};
        }
        @import url('https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $fFamily) }}:wght@300;400;500;600;700&display=swap');
        body { font-family: '{{ $fFamily }}', sans-serif; }
        .content-wrapper { min-height: 500px; }
        table { width: 100%; border-collapse: collapse; }
        [x-cloak] { display: none !important; }
        /* Dark mode select/input fixes */
        .dark select option { background-color: #0f172a; color: white; }
        .dark input::placeholder { color: #64748b; }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
        .sidebar-scroll { scrollbar-width: thin; scrollbar-color: #334155 transparent; }

        /* ================================================
           RTL GLOBAL FIXES — All Admin Pages
           ================================================ */

        /* Arabic font for RTL */
        [dir="rtl"] body,
        [dir="rtl"] { font-family: 'Tajawal', 'Cairo', sans-serif; }

        /* Fix Tailwind space-x utilities in RTL */
        [dir="rtl"] .space-x-1 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-2 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-3 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-4 > :not([hidden]) ~ :not([hidden]),
        [dir="rtl"] .space-x-6 > :not([hidden]) ~ :not([hidden]) {
            --tw-space-x-reverse: 1;
        }

        /* Icon–Text gap: swap mr/ml for icon spacing */
        [dir="rtl"] .mr-1 { margin-right: 0 !important; margin-left: 0.25rem !important; }
        [dir="rtl"] .mr-2 { margin-right: 0 !important; margin-left: 0.5rem  !important; }
        [dir="rtl"] .mr-3 { margin-right: 0 !important; margin-left: 0.75rem !important; }
        [dir="rtl"] .mr-4 { margin-right: 0 !important; margin-left: 1rem    !important; }
        [dir="rtl"] .ml-1 { margin-left: 0 !important;  margin-right: 0.25rem !important; }
        [dir="rtl"] .ml-2 { margin-left: 0 !important;  margin-right: 0.5rem  !important; }
        [dir="rtl"] .ml-3 { margin-left: 0 !important;  margin-right: 0.75rem !important; }
        [dir="rtl"] .ml-4 { margin-left: 0 !important;  margin-right: 1rem    !important; }
        [dir="rtl"] .ml-auto { margin-left: 0 !important; margin-right: auto !important; }

        /* Padding swap */
        [dir="rtl"] .pl-4 { padding-left: 0 !important; padding-right: 1rem    !important; }
        [dir="rtl"] .pl-5 { padding-left: 0 !important; padding-right: 1.25rem !important; }
        [dir="rtl"] .pl-6 { padding-left: 0 !important; padding-right: 1.5rem  !important; }
        [dir="rtl"] .pr-4 { padding-right: 0 !important; padding-left: 1rem    !important; }
        [dir="rtl"] .pr-5 { padding-right: 0 !important; padding-left: 1.25rem !important; }
        [dir="rtl"] .pr-6 { padding-right: 0 !important; padding-left: 1.5rem  !important; }

        /* Text alignment */
        [dir="rtl"] .text-left  { text-align: right !important; }
        [dir="rtl"] .text-right { text-align: left  !important; }
        [dir="rtl"] th, [dir="rtl"] td { text-align: right; }

        /* Sidebar sub-menu indent */
        [dir="rtl"] aside nav .pl-4 { padding-left: 0 !important; padding-right: 1rem !important; }

        /* Alert border: left-4 → right-4 */
        [dir="rtl"] .border-l-4 {
            border-left-width: 0 !important;
            border-right-width: 4px !important;
            border-radius: 0 0.5rem 0.5rem 0 !important;
        }
        [dir="rtl"] .rounded-r-lg { border-radius: 0.5rem 0 0 0.5rem !important; }

        /* Dropdowns: open to the left in RTL */
        [dir="rtl"] .ltr\:right-0 { right: auto !important; left: 0 !important; }

        /* Notification dropdown — stays on the right */
        [dir="rtl"] .absolute.right-0.w-80 { right: 0 !important; left: auto !important; }

        /* Notification badge */
        [dir="rtl"] .translate-x-1\/4 { --tw-translate-x: -25% !important; }

        /* Forms */
        [dir="rtl"] input:not([type="checkbox"]):not([type="radio"]):not([type="color"]),
        [dir="rtl"] textarea,
        [dir="rtl"] select { text-align: right; direction: rtl; }
        [dir="rtl"] label { text-align: right; }

        /* Arrow/chevron icons — flip direction */
        [dir="rtl"] .fa-arrow-left,
        [dir="rtl"] .fa-arrow-right,
        [dir="rtl"] .fa-chevron-left,
        [dir="rtl"] .fa-chevron-right,
        [dir="rtl"] .fa-angle-left,
        [dir="rtl"] .fa-angle-right,
        [dir="rtl"] .fa-arrow-right-from-bracket { display: inline-block; transform: scaleX(-1); }

        /* Progress bars — keep LTR so they fill correctly */
        [dir="rtl"] .h-2 > div,
        [dir="rtl"] .h-2\.5 > div { direction: ltr; }

        /* Pagination */
        [dir="rtl"] nav[aria-label] { direction: rtl; }
    </style>
    {{-- Arabic font preload for RTL --}}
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
        },
        init() {
            if (typeof window.Echo !== 'undefined') {
                window.Echo.private('App.Models.User.{{ auth()->id() }}')
                    .notification((notification) => {
                        toastr.info(notification.message, notification.title || 'Notification', {
                            progressBar: true,
                            positionClass: 'toast-bottom-right',
                            timeOut: 10000
                        });
                        
                        // Update UI counts if needed
                        let badge = document.getElementById('notification-badge');
                        if (badge) {
                            let count = parseInt(badge.innerText) || 0;
                            badge.innerText = count + 1;
                            badge.style.display = 'inline-flex';
                        }
                    });
            }
        }
    }" 
    :class="{ 'dark': darkMode }"
    class="bg-gray-50 dark:bg-slate-900 transition-colors duration-300"
>
    @if(session()->has('impersonating_hotel') && session()->has('original_user_id') && auth()->id() != session('original_user_id'))
    <div class="bg-rose-600 text-white text-center text-xs font-bold py-2.5 px-4 shadow-lg w-full z-50 flex justify-center items-center gap-4 border-b-2 border-rose-800">
        <div class="flex items-center gap-2">
            <span class="animate-pulse w-2 h-2 rounded-full bg-yellow-300 inline-block"></span>
            <i class="fa-solid fa-user-secret mr-1 text-yellow-300"></i>
            <span>
                <strong>{{ __('nav.impersonation_mode') }}</strong> —
                {{ __('nav.viewing_as_hotel_admin') }}
                {{ __('nav.actions_logged_under', ['admin' => session('impersonating_admin_name', 'Super Admin')]) }}
            </span>
        </div>
        <a href="{{ route('superadmin.impersonate.leave') }}"
           class="ml-4 bg-white text-rose-700 font-black px-4 py-1 rounded-lg shadow hover:bg-rose-50 transition text-xs uppercase tracking-widest">
            <i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> {{ __('nav.exit_impersonation') }}
        </a>
    </div>
    @endif
    <div class="flex @if(session()->has('impersonating_hotel') && session()->has('original_user_id') && auth()->id() != session('original_user_id')) h-[calc(100vh-40px)] @else h-screen @endif overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 text-white flex-shrink-0 flex flex-col shadow-2xl z-40" style="background-color: var(--sidebar-color)">
            <div class="p-6">
                @if(isset($current_hotel) && $current_hotel->logo)
                    <img src="{{ asset($current_hotel->logo) }}" class="h-10 w-auto mb-3" alt="Hotel Logo">
                @elseif(isset($settings['site_logo']) && $settings['site_logo'])
                    <img src="{{ asset($settings['site_logo']) }}" class="h-10 w-auto mb-3" alt="Logo">
                @endif
                <h2 class="text-xl font-bold tracking-wider uppercase truncate">{{ $current_hotel->name ?? $settings['site_name'] ?? 'Elite Hotel' }}</h2>
                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-widest font-bold">{{ __('nav.admin_management') }}</p>
            </div>
            <nav class="mt-6 px-4 space-y-2 flex-1 overflow-y-auto sidebar-scroll pb-10">
                {{-- 1. Main Dashboard --}}
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary' : 'hover:bg-slate-800' }} transition shadow-sm">
                    <i class="fa-solid fa-gauge w-5 text-indigo-400"></i>
                    <span class="font-bold">{{ __('nav.dashboard') }}</span>
                </a>

                {{-- 1.5 My Department (For Managers) --}}
                @if(auth()->user()->hasRole('Department Manager') && auth()->user()->department_id)
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-rose-400 uppercase">{{ __('nav.my_department') }}</p>
                
                @php
                    $dept = DB::table('departments')->find(auth()->user()->department_id);
                @endphp
                
                <a href="{{ route('admin.hr.employees.index', ['department_id' => auth()->user()->department_id]) }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition">
                    <i class="fa-solid fa-users-viewfinder w-5 text-sky-400"></i>
                    <span>{{ __('nav.employee_directory') }}</span>
                </a>
                <a href="{{ route('admin.hr.shifts.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition">
                    <i class="fa-solid fa-clock w-5 text-emerald-400"></i>
                    <span>{{ __('nav.shift_roster') }}</span>
                </a>
                <a href="{{ route('admin.hr.leaves.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition">
                    <i class="fa-solid fa-calendar-check w-5 text-amber-400"></i>
                    <span>{{ __('nav.leave_approvals') }}</span>
                </a>
                <a href="{{ route('admin.tasks.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition">
                    <i class="fa-solid fa-list-check w-5 text-rose-400"></i>
                    <span>{{ __('nav.task_board') }}</span>
                </a>
                @endif

                {{-- 2. Operations Center (Front Office / Guest Services) --}}
                @canany(['view bookings', 'manage rooms', 'manage guest services'])
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-indigo-400 uppercase">{{ __('nav.operational_center') }}</p>
                
                <a href="{{ route('admin.front-office.arrivals') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.front-office.arrivals') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-plane-arrival w-5 text-emerald-400"></i>
                    <span>{{ __('nav.arrivals_check_in') }}</span>
                </a>
                <a href="{{ route('admin.front-office.in-house') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.front-office.in-house') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-user-check w-5 text-blue-400"></i>
                    <span>{{ __('nav.in_house_guests') }}</span>
                </a>
                <a href="{{ route('admin.front-office.departures') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.front-office.departures') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-plane-departure w-5 text-rose-400"></i>
                    <span>{{ __('nav.departures_check_out') }}</span>
                </a>
                <a href="{{ route('admin.front-office.room-status') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.front-office.room-status') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-map-location-dot w-5 text-amber-400"></i>
                    <span>{{ __('nav.live_room_inventory') }}</span>
                </a>
                @endcanany

                {{-- 2. Core Operations --}}
                @canany(['view bookings', 'manage rooms', 'manage housekeeping', 'manage customers'])
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-slate-500 uppercase">{{ __('nav.core_management') }}</p>
                
                @can('view bookings')
                <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.bookings.index') || request()->routeIs('admin.bookings.create') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-calendar-check w-5 text-emerald-400"></i>
                    <span>{{ __('nav.bookings') }}</span>
                </a>
                <a href="{{ route('admin.bookings.calendar') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.bookings.calendar') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-calendar-days w-5 text-indigo-300"></i>
                    <span>{{ __('nav.booking_calendar') }}</span>
                </a>
                @endcan

                @can('manage rooms')
                <a href="{{ route('admin.rooms.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.rooms.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-bed w-5 text-blue-400"></i>
                    <span>{{ __('nav.room_inventory') }}</span>
                </a>
                @endcan

                @can('manage housekeeping')
                <a href="{{ route('admin.housekeeping.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.housekeeping.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-broom w-5 text-amber-400"></i>
                    <span>{{ __('nav.housekeeping') }}</span>
                </a>
                @endcan

                @can('manage customers')
                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.customers.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-users w-5 text-teal-400"></i>
                    <span>{{ __('nav.customers') }}</span>
                </a>
                @endcan

                @if(auth()->user()->hasRole(['Hotel Admin', 'Super Admin']))
                <a href="{{ route('admin.branches.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.branches.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-code-branch w-5 text-slate-400"></i>
                    <span>{{ __('nav.manage_branches') }}</span>
                </a>
                @endif
                @endcanany

                {{-- 3. Logistics & Tasks --}}
                @if(auth()->user()->hasRole(['Hotel Admin', 'Super Admin']))
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-slate-500 uppercase">{{ __('nav.logistics_tasks') }}</p>
                <a href="{{ route('admin.tasks.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.tasks.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-clipboard-list w-5 text-rose-500"></i>
                    <span class="font-bold text-rose-100">{{ __('nav.departmental_tasks') }}</span>
                </a>
                @can('manage kitchen')
                <a href="{{ route('admin.restaurant.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.restaurant.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-utensils w-5 text-orange-400"></i>
                    <span>{{ __('nav.restaurant_management') }}</span>
                </a>
                @endcan
                @can('manage inventory')
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.inventory.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-boxes-stacked w-5 text-blue-300"></i>
                    <span>{{ __('nav.stock_inventory') }}</span>
                </a>
                @endcan
                @endif
                
                {{-- Service Departments (Admin only view, or specific perms) --}}
                @if(auth()->user()->hasRole(['Hotel Admin', 'Super Admin']))
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-slate-500 uppercase">{{ __('nav.service_departments') }}</p>
                
                <a href="{{ route('admin.maintenance.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.maintenance.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-wrench w-5 text-zinc-400"></i>
                    <span>{{ __('nav.maintenance') }}</span>
                </a>

                <a href="{{ route('admin.concierge.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.concierge.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-bell-concierge w-5 text-amber-300"></i>
                    <span>{{ __('nav.concierge') }}</span>
                </a>

                <a href="{{ route('admin.security.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.security.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-shield-halved w-5 text-slate-400"></i>
                    <span>{{ __('nav.security_log') }}</span>
                </a>

                <a href="{{ route('admin.spa.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.spa.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-spa w-5 text-pink-400"></i>
                    <span>{{ __('nav.spa_wellness') }}</span>
                </a>

                <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.events.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-calendar-star w-5 text-violet-400"></i>
                    <span>{{ __('nav.event_management') }}</span>
                </a>

                <a href="{{ route('admin.laundry.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.laundry.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-shirt w-5 text-cyan-300"></i>
                    <span>{{ __('nav.laundry_services') }}</span>
                </a>
                @endif

                @if(auth()->user()->hasRole(['Hotel Admin', 'Super Admin']))
                <a href="{{ route('admin.integrations.webhooks.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.integrations.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-satellite-dish w-5 text-indigo-400"></i>
                    <div class="flex justify-between items-center w-full text-xs">
                        <span>{{ __('nav.integration_center') }}</span>
                        @php
                            $failedCount = \App\Models\Webhook::where('status', 'failed')->count();
                        @endphp
                        @if($failedCount > 0)
                            <span class="bg-red-500 text-[9px] px-1.5 py-0.5 rounded-full text-white">{{ $failedCount }}</span>
                        @endif
                    </div>
                </a>
                @endif

                {{-- 4. Revenue & Marketing --}}
                @canany(['view finance reports', 'manage finance', 'view analytics', 'manage ota channels', 'manage rooms', 'manage marketing'])
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-slate-500 uppercase">{{ __('nav.finance_revenue') }}</p>
                @can('view finance reports')
                <a href="{{ route('admin.finance.dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.finance.dashboard') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-chart-line w-5 text-indigo-400"></i>
                    <span>{{ __('nav.financial_overview') }}</span>
                </a>
                @endcan
                @can('manage finance')
                <a href="{{ route('admin.finance.expenses.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.finance.expenses.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-receipt w-5 text-slate-300"></i>
                    <span>{{ __('nav.track_expenses') }}</span>
                </a>
                @endcan
                @can('view analytics')
                <a href="{{ route('admin.analytics.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.analytics.index') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-chart-pie w-5 text-emerald-400"></i>
                    <span>{{ __('nav.bi_analytics') }}</span>
                </a>
                @endcan
                @can('manage ota channels')
                <a href="{{ route('admin.channels.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.channels.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-globe w-5 text-cyan-400"></i>
                    <span>{{ __('nav.ota_channels') }}</span>
                </a>
                @endcan
                @can('manage rooms')
                <a href="{{ route('admin.pricing-rules.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.pricing-rules.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-tags w-5 text-amber-400"></i>
                    <span>{{ __('nav.smart_pricing') }}</span>
                </a>
                @endcan
                @can('manage marketing')
                <a href="{{ route('admin.marketing.crm.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.marketing.crm.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-user-tag w-5 text-rose-400"></i>
                    <span>{{ __('nav.guest_crm') }}</span>
                </a>
                <a href="{{ route('admin.marketing.coupons.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.marketing.coupons.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-ticket w-5 text-amber-300"></i>
                    <span>{{ __('nav.promo_codes') }}</span>
                </a>
                @endcan
                @endcanany

                {{-- 5. Human Resources (Collapsible) --}}
                @canany(['view hr', 'manage hr'])
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-slate-500 uppercase">{{ __('nav.hr_management') }}</p>
                <div x-data="{ hrOpen: {{ request()->is('*/hr/*') ? 'true' : 'false' }} }">
                    <button @click="hrOpen = !hrOpen" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-slate-800 transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-people-group w-5 text-sky-400"></i>
                            <span class="font-semibold">{{ __('nav.hr_center') }}</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': hrOpen}"></i>
                    </button>
                    <div x-show="hrOpen" x-collapse class="pl-4 space-y-1 mt-1 border-l border-slate-700 ml-5">
                        <a href="{{ route('admin.hr.departments.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.departments.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.departments') }}</span>
                        </a>
                        <a href="{{ route('admin.hr.employees.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.employees.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.employees') }}</span>
                        </a>
                        <a href="{{ route('admin.hr.attendance.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.attendance.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.attendance') }}</span>
                        </a>
                        <a href="{{ route('admin.hr.shifts.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.shifts.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.shifts') }}</span>
                        </a>
                        <a href="{{ route('admin.hr.leaves.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.leaves.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.leave_requests') }}</span>
                        </a>
                        @can('manage hr')
                        <a href="{{ route('admin.hr.payroll.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.payroll.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.payroll') }}</span>
                        </a>
                        <a href="{{ route('admin.hr.performance.index') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.performance.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.performance') }}</span>
                        </a>
                        <a href="{{ route('admin.hr.reports.dashboard') }}" class="flex items-center gap-3 p-2.5 rounded-lg {{ request()->routeIs('admin.hr.reports.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition text-xs">
                            <span>{{ __('nav.hr_analytics') }}</span>
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany

                {{-- 6. System & Support --}}
                @if(auth()->user()->hasRole(['Hotel Admin', 'Super Admin']))
                <p class="px-3 pt-4 text-[10px] font-black tracking-[0.2em] text-slate-500 uppercase">{{ __('nav.system_support') }}</p>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-gears w-5 text-slate-400"></i>
                    <span>{{ __('nav.hotel_settings') }}</span>
                </a>
                <a href="{{ route('admin.payment-gateways.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.payment-gateways.*') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-credit-card w-5 text-emerald-400"></i>
                    <span>{{ __('nav.payments') }}</span>
                </a>
                <a href="{{ route('admin.activity-log') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.activity-log') ? 'bg-primary' : 'hover:bg-slate-800' }} transition">
                    <i class="fa-solid fa-clock-rotate-left w-5 text-amber-400"></i>
                    <span>{{ __('nav.activity_audit') }}</span>
                </a>
                @endif
                
                @if(auth()->user()->hasRole('Hotel Admin') || auth()->user()->hasRole('Super Admin'))
                <a href="{{ route('admin.settings.theme') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('admin.settings.theme') ? 'bg-primary' : 'hover:bg-slate-800' }} transition border-t border-slate-800 mt-2">
                    <i class="fa-solid fa-palette w-5 text-fuchsia-400"></i>
                    <span>{{ __('nav.theme_settings') }}</span>
                </a>
                @endif
                
                {{-- Super Admin Section --}}
                @role('Super Admin')
                <div class="pt-4 mt-2 border-t border-slate-800 bg-slate-900/50 rounded-xl p-2">
                    <p class="px-3 text-[10px] font-black tracking-widest text-rose-500 uppercase mb-2">{{ __('nav.network_admin') }}</p>
                    <a href="{{ route('superadmin.hotels.index') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.hotels.*') ? 'bg-rose-600' : 'hover:bg-slate-800' }} transition">
                        <i class="fa-solid fa-city w-5"></i>
                        <span class="text-xs">{{ __('nav.manage_hotels') }}</span>
                    </a>
                    <a href="{{ route('superadmin.analytics') }}" class="flex items-center gap-3 p-3 rounded-lg {{ request()->routeIs('superadmin.analytics') ? 'bg-rose-600' : 'hover:bg-slate-800' }} transition text-xs">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>{{ __('nav.platform_analytics') }}</span>
                    </a>
                </div>
                @endrole
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-auto">
            <header class="bg-white dark:bg-slate-800 border-b dark:border-slate-700 p-4 flex justify-between items-center shadow-sm transition-colors z-30">
                <div class="flex items-center gap-6">
                    <h1 class="text-xl font-semibold text-slate-800 dark:text-white">@yield('page_title')</h1>
                    
                    {{-- Live Clock & Date --}}
                    <div class="hidden md:flex items-center gap-3 px-4 py-1.5 bg-slate-50 dark:bg-slate-900/50 rounded-full border border-slate-100 dark:border-slate-700">
                        <div class="flex items-center gap-2 text-primary">
                            <i class="fa-regular fa-clock text-xs"></i>
                            <span id="live-clock" class="text-sm font-black tracking-tight">--:--:--</span>
                        </div>
                        <div class="w-px h-3 bg-slate-200 dark:bg-slate-700"></div>
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400">
                            <i class="fa-regular fa-calendar text-[10px]"></i>
                            <span id="live-date" class="text-[10px] font-bold uppercase tracking-wider">-- --- ----</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    
                    <!-- Branch Switcher -->
                    @php
                        $userBranches = auth()->user()->hasRole(['Super Admin', 'Hotel Admin']) 
                            ? (isset($current_hotel) ? $current_hotel->branches : collect())
                            : (auth()->user()->branch_id ? \App\Models\Branch::where('id', auth()->user()->branch_id)->get() : collect());
                    @endphp
                    @if($userBranches->count() > 0)
                    <div x-data="{ branchOpen: false }" class="relative">
                        <button @click="branchOpen = !branchOpen" class="flex items-center gap-2 p-2 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition border border-indigo-100 dark:border-indigo-800">
                            <i class="fa-solid fa-code-branch"></i>
                            <span class="text-sm font-medium truncate max-w-[120px]">
                                {{ current_branch() ? current_branch()->name : __('nav.all_branches') }}
                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="branchOpen" @click.away="branchOpen = false" x-transition class="absolute ltr:right-0 rtl:left-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-lg shadow-xl z-50 border border-slate-100 dark:border-slate-700 overflow-hidden" style="display: none;">
                            <a href="{{ request()->fullUrlWithQuery(['branch_id' => 'all']) }}" class="block px-4 py-2 text-sm {{ !current_branch() ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-bold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700' }} transition">
                                <i class="fa-solid fa-globe w-4 text-center mr-2"></i> {{ __('nav.all_branches') }}
                            </a>
                            @foreach($userBranches as $b)
                            <a href="{{ request()->fullUrlWithQuery(['branch_id' => $b->id]) }}" class="block px-4 py-2 text-sm {{ current_branch() && current_branch()->id == $b->id ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-bold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700' }} transition">
                                <i class="fa-solid fa-building w-4 text-center mr-2"></i> {{ $b->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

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
                                <h3 class="font-bold text-slate-800 dark:text-white text-sm">{{ __('nav.notifications') }}</h3>
                                <a href="{{ route('admin.notifications.index') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline font-medium">{{ __('nav.view_all') }}</a>
                            </div>
                            <div id="notification-list" class="max-h-80 overflow-y-auto">
                                @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                <div class="px-4 py-3 border-b dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition border-notification">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-semibold text-slate-800 dark:text-white truncate">{{ $notification->data['title'] ?? __('nav.alert') }}</h4>
                                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 line-clamp-2 leading-relaxed">{{ $notification->data['message'] ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex justify-between items-center">
                                        <span class="text-[10px] text-slate-400 font-medium"><i class="fa-regular fa-clock ltr:mr-1 rtl:ml-1"></i>{{ $notification->created_at->diffForHumans() }}</span>
                                        <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[11px] text-indigo-600 dark:text-indigo-400 hover:underline font-medium">{{ __('nav.mark_as_read') }}</button>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                <div class="p-6 text-center text-slate-500 dark:text-slate-400 text-sm flex flex-col items-center">
                                    <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-2">
                                        <i class="fa-regular fa-bell-slash text-xl text-slate-400"></i>
                                    </div>
                                    <p>{{ __('nav.no_new_notifications') }}</p>
                                </div>
                                @endforelse
                            </div>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <div class="p-2 bg-slate-50 dark:bg-slate-900/50 border-t dark:border-slate-700 text-center">
                                <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition font-medium w-full py-1">{{ __('nav.mark_all_as_read') }}</button>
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

            <main class="p-6 flex-1 relative">
                {{-- 📡 UNIVERSAL PLATFORM BROADCAST BANNER 📡 --}}
                @if(isset($activeBroadcast) && $activeBroadcast)
                <div class="mb-6 animate-in slide-in-from-top duration-500">
                    <div class="relative overflow-hidden rounded-2xl border shadow-lg 
                        @if($activeBroadcast->type === 'danger') bg-rose-50 border-rose-200 text-rose-800 dark:bg-rose-900/20 dark:border-rose-800/50 dark:text-rose-300
                        @elseif($activeBroadcast->type === 'warning') bg-amber-50 border-amber-200 text-amber-800 dark:bg-amber-900/20 dark:border-amber-800/50 dark:text-amber-300
                        @elseif($activeBroadcast->type === 'success') bg-emerald-50 border-emerald-200 text-emerald-800 dark:bg-emerald-900/20 dark:border-emerald-800/50 dark:text-emerald-300
                        @else bg-indigo-50 border-indigo-200 text-indigo-800 dark:bg-indigo-900/20 dark:border-indigo-800/50 dark:text-indigo-300
                        @endif">
                        
                        <div class="px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="w-10 h-10 rounded-xl flex flex-shrink-0 items-center justify-center 
                                    @if($activeBroadcast->type === 'danger') bg-rose-500/20 text-rose-600
                                    @elseif($activeBroadcast->type === 'warning') bg-amber-500/20 text-amber-600
                                    @else bg-indigo-500/20 text-indigo-600 @endif">
                                    <i class="fa-solid @if($activeBroadcast->type === 'danger') fa-circle-exclamation @elseif($activeBroadcast->type === 'warning') fa-triangle-exclamation @else fa-bullhorn @endif text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-black uppercase tracking-wider mb-0.5">{{ $activeBroadcast->title }}</h4>
                                    <div class="text-xs font-medium leading-relaxed opacity-90">
                                        {!! $activeBroadcast->message !!}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                @if($activeBroadcast->link_url)
                                <a href="{{ $activeBroadcast->link_url }}" target="_blank" class="px-4 py-2 bg-white/80 dark:bg-white/10 hover:bg-white dark:hover:bg-white/20 transition rounded-lg text-xs font-black uppercase tracking-widest shadow-sm">
                                    {{ $activeBroadcast->link_label ?? __('nav.learn_more') }}
                                </a>
                                @endif

                                @if($activeBroadcast->is_dismissible)
                                <form action="{{ route('broadcasts.dismiss', $activeBroadcast) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 hover:bg-black/5 dark:hover:bg-white/5 rounded-lg transition text-sm opacity-50 hover:opacity-100" title="{{ __('nav.dismiss') }}">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>

                        {{-- Subtle background pulse for priority --}}
                        @if($activeBroadcast->type === 'danger' || !$activeBroadcast->is_dismissible)
                        <div class="absolute inset-0 pointer-events-none bg-current opacity-[0.03] animate-pulse"></div>
                        @endif
                    </div>
                </div>
                @endif

                <div class="content-wrapper p-6">
                    @if(session('success'))
                    <div class="mb-4 p-4 bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        <span class="text-sm font-bold">{{ session('success') }}</span>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="mb-4 p-4 bg-rose-100 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
                        <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                        <span class="text-sm font-bold">{{ session('error') }}</span>
                    </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    <!-- Command Palette (Global Search) -->
    <div x-data="{ 
            isOpen: false, 
            search: '', 
            results: [], 
            loading: false,
            selectedIndex: 0,
            init() {
                window.addEventListener('keydown', (e) => {
                    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                        e.preventDefault();
                        this.isOpen = !this.isOpen;
                        if (this.isOpen) {
                            this.$nextTick(() => this.$refs.searchInput.focus());
                        }
                    }
                    if (e.key === 'Escape') this.isOpen = false;
                });
            },
            performSearch() {
                if (this.search.length < 2) {
                    this.results = [];
                    return;
                }
                this.loading = true;
                fetch(`{{ route('admin.global-search') }}?q=${encodeURIComponent(this.search)}`)
                    .then(res => res.json())
                    .then(data => {
                        this.results = data;
                        this.loading = false;
                        this.selectedIndex = 0;
                    });
            },
            navigate() {
                if (this.results[this.selectedIndex]) {
                    window.location.href = this.results[this.selectedIndex].url;
                }
            }
        }" 
        x-show="isOpen" 
        x-cloak
        class="fixed inset-0 z-[100] flex items-start justify-center pt-24 sm:pt-40 px-4"
        @keydown.window.escape="isOpen = false"
    >
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="isOpen = false"></div>

        <div class="relative w-full max-w-xl bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden transform transition-all">
            <div class="p-4 border-b dark:border-slate-700 flex items-center gap-3">
                <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                <input 
                    x-ref="searchInput"
                    type="text" 
                    x-model="search" 
                    @input.debounce.300ms="performSearch()"
                    @keydown.arrow-down.prevent="selectedIndex = (selectedIndex + 1) % results.length"
                    @keydown.arrow-up.prevent="selectedIndex = (selectedIndex - 1 + results.length) % results.length"
                    @keydown.enter="navigate()"
                    placeholder="Search bookings, rooms, employees... (Ctrl+K)" 
                    class="w-full bg-transparent border-none outline-none text-slate-800 dark:text-white font-medium placeholder-slate-400"
                >
                <div class="flex items-center gap-1.5">
                    <kbd class="px-2 py-1 bg-slate-100 dark:bg-slate-700 rounded text-[10px] font-black text-slate-500 uppercase border dark:border-slate-600">ESC</kbd>
                </div>
            </div>

            <div class="max-h-[60vh] overflow-y-auto p-2">
                <template x-if="loading">
                    <div class="p-8 text-center">
                        <i class="fa-solid fa-circle-notch fa-spin text-indigo-500 text-2xl"></i>
                    </div>
                </template>

                <template x-if="!loading && results.length > 0">
                    <div class="space-y-1">
                        <template x-for="(res, index) in results" :key="index">
                            <a 
                                :href="res.url"
                                class="flex items-center gap-4 p-3 rounded-xl transition group"
                                :class="selectedIndex === index ? 'bg-indigo-50 dark:bg-indigo-900/40 border border-indigo-100 dark:border-indigo-800' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 border border-transparent'"
                                @mouseenter="selectedIndex = index"
                            >
                                <div class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center shadow-sm border dark:border-slate-700" :class="res.color">
                                    <i :class="['fa-solid', res.icon]"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="text-xs font-black uppercase tracking-widest text-slate-400" x-text="res.type"></div>
                                    <div class="text-sm font-bold text-slate-700 dark:text-white" x-text="res.title"></div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-indigo-400"></i>
                            </a>
                        </template>
                    </div>
                </template>

                <template x-if="!loading && search.length >= 2 && results.length === 0">
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-magnifying-glass text-slate-300 text-xl"></i>
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 font-medium">No results found for "<span x-text="search" class="font-bold text-slate-800 dark:text-white"></span>"</p>
                    </div>
                </template>

                <template x-if="search.length < 2">
                    <div class="p-6">
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Quick Suggestions</p>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('admin.bookings.index') }}" class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition group">
                                <i class="fa-solid fa-calendar-check text-indigo-500 mb-2"></i>
                                <div class="text-xs font-bold text-slate-700 dark:text-slate-300">Latest Bookings</div>
                            </a>
                            <a href="{{ route('admin.housekeeping.index') }}" class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition group">
                                <i class="fa-solid fa-broom text-emerald-500 mb-2"></i>
                                <div class="text-xs font-bold text-slate-700 dark:text-slate-300">Room Status</div>
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            <div class="p-3 border-t dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5"><kbd class="px-1.5 py-0.5 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded text-slate-500">↵</kbd> Select</span>
                    <span class="flex items-center gap-1.5"><kbd class="px-1.5 py-0.5 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded text-slate-500">↑↓</kbd> Navigate</span>
                </div>
                <span>EliteSaaS Engine</span>
            </div>
        </div>
    </div>

    @stack('modals')
    @stack('scripts')
    
    <script>
        // 📡 Real-time Notifications via Laravel Echo & Reverb
        let lastCount = {{ auth()->user()->unreadNotifications->count() }};
        let originalTitle = document.title;
        let flashInterval = null;

        // Sound configuration
        const notificationSound = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
        notificationSound.volume = 0.4;

        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "10000",
            "preventDuplicates": true
        };

        function startTabFlash(count) {
            if (flashInterval) clearInterval(flashInterval);
            flashInterval = setInterval(() => {
                document.title = document.title === originalTitle 
                    ? `(${count}) New Alert!` 
                    : originalTitle;
            }, 1000);
        }

        function stopTabFlash() {
            if (flashInterval) {
                clearInterval(flashInterval);
                flashInterval = null;
                document.title = originalTitle;
            }
        }

        // Handle focus to stop tab flashing
        window.addEventListener('focus', stopTabFlash);
        
        // Setup Echo
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Echo !== 'undefined') {
                const hotelId = {{ session('impersonating_hotel', auth()->user()->hotel_id) ?? 0 }};
                if (hotelId > 0) {
                    window.Echo.private(`hotel.${hotelId}.bookings`)
                        .listen('BookingCreated', (e) => {
                            // ... existing booking logic ...
                            toastr.success(`New booking received: ${e.booking.booking_number}`, 'New Booking');
                        });

                    // 🔔 Real-time Task Notifications
                    window.Echo.private('App.Models.User.{{ auth()->id() }}')
                        .notification((n) => {
                            // 🔊 Play Sound
                            notificationSound.play().catch(e => console.log("Audio play blocked by browser"));
                            
                            toastr.info(n.title, 'System Update', {
                                onclick: function() { window.location.href = n.link; }
                            });

                            // 🔴 Dynamically Update UI (if badge exists)
                            let badge = $('.fa-bell').parent().find('.bg-rose-500');
                            if (badge.length) {
                                let count = parseInt(badge.text()) + 1;
                                badge.text(count);
                            } else {
                                $('.fa-bell').parent().append(`
                                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 text-white text-[9px] font-black rounded-full flex items-center justify-center animate-bounce">
                                        1
                                    </span>
                                `);
                            }
                        });
                }
            } else {
                console.warn('Laravel Echo is not loaded. Falling back to AJAX polling if necessary.');
            }
        });

        // 🕒 Live Clock Script
        function updateClock() {
            const now = new Date();
            const clockEl = document.getElementById('live-clock');
            const dateEl = document.getElementById('live-date');
            
            if (clockEl && dateEl) {
                // Time
                clockEl.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
                
                // Date
                const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
                dateEl.textContent = now.toLocaleDateString(undefined, options);
            }
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>


