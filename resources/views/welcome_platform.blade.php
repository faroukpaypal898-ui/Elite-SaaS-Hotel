<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('frontend.platform_title') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-xl">E</div>
                <span class="font-extrabold tracking-tight text-xl text-slate-900">EliteSaaS</span>
            </div>
            <div class="flex gap-4 items-center">
                <!-- Language Switcher -->
                <div class="relative group mr-4">
                    <button class="flex items-center gap-2 px-3 py-2 text-slate-600 font-semibold hover:text-slate-900 transition bg-slate-100 rounded-lg">
                        <span class="uppercase">{{ app()->getLocale() }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-40 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <form action="{{ route('locale.switch') }}" method="POST">
                            @csrf
                            <input type="hidden" name="locale" value="en">
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 first:rounded-t-xl {{ app()->getLocale() == 'en' ? 'font-bold text-indigo-600 bg-indigo-50' : '' }}">English</button>
                        </form>
                        <form action="{{ route('locale.switch') }}" method="POST">
                            @csrf
                            <input type="hidden" name="locale" value="ar">
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 {{ app()->getLocale() == 'ar' ? 'font-bold text-indigo-600 bg-indigo-50' : '' }}">العربية</button>
                        </form>
                        <form action="{{ route('locale.switch') }}" method="POST">
                            @csrf
                            <input type="hidden" name="locale" value="fr">
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 last:rounded-b-xl {{ app()->getLocale() == 'fr' ? 'font-bold text-indigo-600 bg-indigo-50' : '' }}">Français</button>
                        </form>
                    </div>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition">{{ __('frontend.go_to_dashboard') }}</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 text-red-600 font-bold hover:text-red-700 transition">{{ __('frontend.sign_out') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 text-slate-600 font-semibold hover:text-slate-900 transition">{{ __('frontend.login') }}</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">{{ __('frontend.start_free_trial') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-24 px-4 text-center max-w-4xl mx-auto">
        <div class="inline-block px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 font-bold text-sm mb-6 border border-indigo-100">{{ __('frontend.multi_branch_support') }}</div>
        <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight mb-8">
            {{ __('frontend.manage_hotels_prestige') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500">{{ __('frontend.absolute_prestige') }}</span>
        </h1>
        <p class="text-lg md:text-xl text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
            {{ __('frontend.platform_description') }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#pricing" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition shadow-xl shadow-indigo-200 text-lg">{{ __('frontend.see_pricing') }}</a>
            <a href="#hotels" class="px-8 py-4 bg-white text-slate-700 border border-slate-200 font-bold rounded-2xl hover:bg-slate-50 transition text-lg">{{ __('frontend.explore_joined_hotels') }}</a>
        </div>
    </section>

    <!-- Features Grid -->
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-xs font-black uppercase tracking-[0.2em] text-indigo-600 mb-4">{{ __('frontend.engine_of_hospitality') }}</h2>
                <h3 class="text-4xl font-extrabold text-slate-900 leading-tight">{{ __('frontend.built_for_scaling_hotels') }}</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                <!-- Feature 1: Multi-Branch -->
                <div class="group">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 transition-all group-hover:bg-indigo-600 group-hover:text-white group-hover:rotate-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">{{ __('frontend.multi_property_control') }}</h4>
                    <p class="text-slate-500 leading-relaxed">{{ __('frontend.multi_property_desc') }}</p>
                </div>

                <!-- Feature 2: Guest Portal -->
                <div class="group">
                    <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 transition-all group-hover:bg-emerald-600 group-hover:text-white group-hover:-rotate-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">{{ __('frontend.contactless_guest_exp') }}</h4>
                    <p class="text-slate-500 leading-relaxed">{{ __('frontend.guest_exp_desc') }}</p>
                </div>

                <!-- Feature 3: Operations -->
                <div class="group">
                    <div class="w-16 h-16 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-6 transition-all group-hover:bg-rose-600 group-hover:text-white group-hover:scale-110">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">{{ __('frontend.operational_engine') }}</h4>
                    <p class="text-slate-500 leading-relaxed">{{ __('frontend.ops_engine_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Hotels Showcase -->
    <section id="hotels" class="py-20 bg-slate-50 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900">{{ __('frontend.trusted_by_elite_brands') }}</h2>
                <p class="text-slate-500 mt-4">{{ __('frontend.discover_hotels_powered') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($hotels as $hotel)
                <div class="border border-slate-100 p-6 rounded-3xl bg-slate-50 hover:shadow-xl transition-shadow group">
                    <div class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center mb-6 shadow-sm overflow-hidden text-2xl font-bold" style="color: {{ $hotel->primary_color }}">
                        {{ substr($hotel->name, 0, 1) }}
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $hotel->name }}</h3>
                    <p class="text-sm text-slate-500 mb-6">{{ $hotel->city }}, {{ $hotel->country }}</p>
                    <a href="http://{{ $hotel->subdomain ?: $hotel->slug }}.{{ env('APP_DOMAIN', 'localhost') }}:8000" class="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 group-hover:text-indigo-700">
                        {{ __('frontend.visit_booking_portal') }} &rarr;
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-24 bg-slate-900 text-white text-center">
        <h2 class="text-4xl font-extrabold mb-4">{{ __('frontend.simple_transparent_pricing') }}</h2>
        <p class="text-slate-400 mb-16">{{ __('frontend.pay_only_money') }}</p>
        
        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($plans as $plan)
            <div class="bg-slate-800 rounded-3xl p-8 border border-slate-700 shadow-2xl relative overflow-hidden text-left flex flex-col group hover:border-indigo-500 transition-colors">
                <h3 class="text-2xl font-bold mb-2 relative z-10">{{ $plan->name }}</h3>
                <div class="text-5xl font-extrabold mb-6 relative z-10">${{ number_format($plan->price_monthly, 0) }}<span class="text-lg text-slate-400 font-medium">/mo</span></div>
                <ul class="space-y-4 mb-8 text-slate-300 relative z-10 flex-1">
                    <li class="flex items-center gap-3"><span class="text-emerald-400">✔</span> {{ $plan->max_rooms }} {{ __('frontend.rooms') }}</li>
                    <li class="flex items-center gap-3"><span class="text-emerald-400">✔</span> {{ $plan->max_branches }} {{ __('frontend.branches') }}</li>
                    <li class="flex items-center gap-3"><span class="text-emerald-400">✔</span> {{ __('frontend.double_entry_accounting') }}</li>
                    <li class="flex items-center gap-3"><span class="text-emerald-400">✔</span> {{ __('frontend.dynamic_custom_themes') }}</li>
                </ul>
                @auth
                    @if(!auth()->user()->hotel_id)
                        <button onclick="openModal({{ $plan->id }}, '{{ $plan->name }}')" class="block w-full py-4 text-center bg-indigo-500 text-white font-bold rounded-xl hover:bg-indigo-600 transition relative z-10 mt-auto">{{ __('frontend.choose_plan') }} {{ $plan->name }}</button>
                    @else
                        <a href="{{ route('dashboard') }}" class="block w-full py-4 text-center bg-slate-700 text-slate-300 font-bold rounded-xl hover:bg-slate-600 transition relative z-10 mt-auto">{{ __('frontend.go_to_dashboard') }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full py-4 text-center bg-indigo-500 text-white font-bold rounded-xl hover:bg-indigo-600 transition relative z-10 mt-auto">{{ __('frontend.signin_to_choose') }}</a>
                @endauth
            </div>
            @endforeach
        </div>
    </section>

    <!-- Subscription Modal -->
    <div id="sub-modal" class="fixed inset-0 z-50 hidden bg-slate-900/80 backdrop-blur-sm overflow-y-auto" onclick="if(event.target === this) closeModal()">
        <div class="min-h-screen flex items-center justify-center p-4">
            <div class="bg-white text-slate-900 rounded-3xl p-8 max-w-md w-full shadow-2xl relative">
                <button onclick="closeModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                
                <h3 class="text-2xl font-bold mb-2">{{ __('frontend.subscribe_to') }} <span id="modal-plan-name" class="text-indigo-600"></span></h3>
                <p class="text-slate-500 mb-6 text-sm">{{ __('frontend.one_step_away') }}</p>
                
                <form id="subscribe-form" action="" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('frontend.hotel_name') }}</label>
                        <input type="text" name="hotel_name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" placeholder="e.g. Grand Resort">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">{{ __('frontend.subdomain') }}</label>
                        <div class="flex">
                            <input type="text" name="subdomain" required class="w-full bg-slate-50 border border-slate-200 rounded-l-xl p-3 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" placeholder="grandresort">
                            <span class="inline-flex items-center px-3 rounded-r-xl border border-l-0 border-slate-200 bg-slate-100 text-slate-500 text-sm">.{{ env('APP_DOMAIN', 'localhost') }}</span>
                        </div>
                    </div>
                    
                    <div class="pt-4 space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('frontend.select_gateway') }}</p>
                        @php
                            $gateways = \App\Models\PaymentGateway::withoutGlobalScope('tenant')->whereNull('hotel_id')->where('is_active', true)->get();
                        @endphp
                        @foreach($gateways as $gateway)
                        <label class="flex items-center p-4 border border-slate-200 rounded-xl cursor-pointer hover:border-indigo-500 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                            <input type="radio" name="gateway" value="{{ $gateway->name }}" required class="text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-3 font-semibold">{{ $gateway->display_name }}</span>
                        </label>
                        @endforeach
                    </div>

                    <button type="submit" class="w-full py-4 mt-6 bg-slate-900 text-white font-bold rounded-xl hover:bg-black transition shadow-lg">{{ __('frontend.confirm_setup_hotel') }}</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(planId, planName) {
            document.getElementById('modal-plan-name').innerText = planName;
            document.getElementById('subscribe-form').action = "/subscribe/" + planId;
            document.getElementById('sub-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            document.getElementById('sub-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>

</body>
</html>
