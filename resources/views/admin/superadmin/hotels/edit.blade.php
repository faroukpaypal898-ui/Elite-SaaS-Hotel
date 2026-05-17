@extends('layouts.superadmin')

@section('title', 'Edit Hotel')
@section('page_title', 'Hotel Configuration')

@section('content')
@php
    $inputClasses = "w-full rounded-2xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-sm font-bold text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300 py-3.5 px-4 shadow-sm";
    $labelClasses = "block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 px-1";
    $lockedClasses = "w-full rounded-2xl border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/80 text-sm font-black text-slate-400 dark:text-slate-600 py-3.5 px-4 focus:ring-0 cursor-not-allowed shadow-none";
    $specialClasses = "w-full rounded-2xl border-indigo-100 dark:border-indigo-900/30 bg-indigo-50/30 dark:bg-indigo-900/20 text-sm font-black text-indigo-600 dark:text-indigo-400 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300 py-3.5 px-4";
@endphp

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-800 dark:text-white uppercase tracking-tight">Hotel Configuration</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Fine-tune tenant settings, branding, and subscription parameters.</p>
    </div>
    <a href="{{ route('superadmin.hotels.index') }}" class="px-5 py-2.5 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 dark:hover:bg-slate-700 transition flex items-center gap-2 shadow-sm">
        <i class="fa-solid fa-arrow-left text-xs"></i> Back to Fleet
    </a>
</div>

<form action="{{ route('superadmin.hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left Column: Identity & Branding --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Core Identity Card --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40">
                    <h3 class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Core Identity & Experience</h3>
                </div>
                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="{{ $labelClasses }}">Hotel Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $hotel->name) }}" required class="{{ $inputClasses }}" placeholder="e.g. Grand Plaza Hotel">
                            @error('name') <span class="error-msg text-[10px] font-black text-rose-500 uppercase mt-2 px-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="{{ $labelClasses }}">Subdomain Identity <span class="text-rose-500">*</span></label>
                            <div class="relative flex items-center">
                                <input type="text" name="subdomain" value="{{ old('subdomain', $hotel->subdomain) }}" required class="{{ $lockedClasses }}" placeholder="hotelname" readonly>
                                <span class="absolute right-4 text-[9px] font-black text-slate-400 dark:text-slate-600 uppercase bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700">
                                    .{{ env('APP_DOMAIN', 'localhost') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="{{ $labelClasses }}">Brand Aesthetic Color</label>
                            <div class="flex items-center gap-4 bg-slate-50 dark:bg-slate-900/80 p-2.5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-inner">
                                <input type="color" name="primary_color" id="primaryColorPicker" value="{{ old('primary_color', $hotel->primary_color) }}" class="h-10 w-16 rounded-xl cursor-pointer border-0 p-0 bg-transparent overflow-hidden shadow-sm">
                                <input type="text" id="primaryColorText" value="{{ old('primary_color', $hotel->primary_color) }}" class="flex-1 bg-transparent border-0 text-slate-500 dark:text-slate-400 font-black text-xs uppercase tracking-widest focus:ring-0 p-0" readonly>
                            </div>
                        </div>

                        <div>
                            <label class="{{ $labelClasses }}">Active User Interface</label>
                            <select name="theme_name" class="{{ $inputClasses }}">
                                <option value="default" @if(old('theme_name', $hotel->theme_name) == 'default') selected @endif>Elite Glassmorphism (Platform Default)</option>
                                @foreach(['light-demo', 'dark-demo', 'light-sidebar-demo', 'dark-sidebar-demo', 'light-togglemenu-demo', 'dark-togglemenu-demo', 'light2-demo'] as $theme)
                                    <option value="{{ $theme }}" @if(old('theme_name', $hotel->theme_name) == $theme) selected @endif>{{ Str::title(str_replace('-', ' ', $theme)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="{{ $labelClasses }}">Mission / Property Description</label>
                        <textarea name="description" rows="4" class="{{ $inputClasses }} leading-relaxed" placeholder="High-level overview of this property...">{{ old('description', $hotel->description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Localization Card --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40">
                    <h3 class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Contact & Localization</h3>
                </div>
                <div class="p-8 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="{{ $labelClasses }}">Primary Admin Email</label>
                            <input type="email" name="email" value="{{ old('email', $hotel->email) }}" class="{{ $inputClasses }}" placeholder="manager@hotel.com">
                        </div>
                        <div>
                            <label class="{{ $labelClasses }}">Direct Support Line</label>
                            <input type="text" name="phone" value="{{ old('phone', $hotel->phone) }}" class="{{ $inputClasses }}" placeholder="+20 ...">
                        </div>
                    </div>

                    <div>
                        <label class="{{ $labelClasses }}">Registered Street Address</label>
                        <input type="text" name="address" value="{{ old('address', $hotel->address) }}" class="{{ $inputClasses }}" placeholder="Street, Building, Area...">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="{{ $labelClasses }}">City HQ</label>
                            <input type="text" name="city" value="{{ old('city', $hotel->city) }}" class="{{ $inputClasses }}" placeholder="City">
                        </div>
                        <div>
                            <label class="{{ $labelClasses }}">Country / Territory</label>
                            <input type="text" name="country" value="{{ old('country', $hotel->country) }}" class="{{ $inputClasses }}" placeholder="Country">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="{{ $labelClasses }}">Regional Timezone</label>
                            <select name="timezone" class="{{ $inputClasses }}">
                                <option value="UTC" @if(old('timezone', $hotel->timezone) == 'UTC') selected @endif>UTC Standard</option>
                                <option value="Europe/London" @if(old('timezone', $hotel->timezone) == 'Europe/London') selected @endif>Europe/London (BST)</option>
                                <option value="Asia/Dubai" @if(old('timezone', $hotel->timezone) == 'Asia/Dubai') selected @endif>Asia/Dubai (GST)</option>
                                <option value="Africa/Cairo" @if(old('timezone', $hotel->timezone) == 'Africa/Cairo') selected @endif>Africa/Cairo (EET)</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $labelClasses }}">Finance Currency Code</label>
                            <input type="text" name="currency" value="{{ old('currency', $hotel->currency) }}" maxlength="3" class="{{ $inputClasses }} uppercase tracking-widest" placeholder="USD">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="space-y-6">
            {{-- Plan & Lifecycle --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-8 space-y-8">
                    <div>
                        <label class="{{ $labelClasses }}">Subscription Architecture</label>
                        <select name="subscription_plan_id" class="{{ $specialClasses }}">
                            <option value="">-- No Active Managed Plan --</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}" @if(old('subscription_plan_id', $hotel->subscription_plan_id) == $plan->id) selected @endif>
                                    {{ $plan->name }} (${{ number_format($plan->price_monthly) }}/mo)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="{{ $labelClasses }}">Lifecycle Status</label>
                        <select name="subscription_status" class="{{ $inputClasses }}">
                            <option value="trial" @if(old('subscription_status', $hotel->subscription_status) == 'trial') selected @endif>Trial Period</option>
                            <option value="active" @if(old('subscription_status', $hotel->subscription_status) == 'active') selected @endif>Active Operations</option>
                            <option value="suspended" @if(old('subscription_status', $hotel->subscription_status) == 'suspended') selected @endif>Temporarily Suspended</option>
                            <option value="expired" @if(old('subscription_status', $hotel->subscription_status) == 'expired') selected @endif>Expired / Terminated</option>
                        </select>
                    </div>

                    <div class="pt-6 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center gap-2">
                           <span class="w-1.5 h-1.5 rounded-full {{ $hotel->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                           Public visibility
                        </span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" @if(old('is_active', $hotel->is_active)) checked @endif>
                            <div class="w-14 h-7 bg-slate-200 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Geospatial Positioning --}}
            <div class="bg-indigo-600 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden group">
                <i class="fa-solid fa-earth-americas absolute -right-4 -bottom-4 text-8xl opacity-10 group-hover:scale-110 transition-transform duration-700"></i>
                <h3 class="text-[10px] font-black uppercase tracking-widest mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot"></i> Fleet Geo-Intelligence
                </h3>
                <div class="space-y-6 relative z-10">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[9px] font-black uppercase opacity-60 mb-2 block tracking-tight">Latitude</label>
                            <input type="text" name="latitude" value="{{ old('latitude', $hotel->latitude) }}" class="w-full bg-white/10 border-0 rounded-2xl text-xs font-black p-3.5 focus:ring-2 focus:ring-white/30 focus:bg-white/20 transition-all outline-none" placeholder="0.0000">
                        </div>
                        <div>
                            <label class="text-[9px] font-black uppercase opacity-60 mb-2 block tracking-tight">Longitude</label>
                            <input type="text" name="longitude" value="{{ old('longitude', $hotel->longitude) }}" class="w-full bg-white/10 border-0 rounded-2xl text-xs font-black p-3.5 focus:ring-2 focus:ring-white/30 focus:bg-white/20 transition-all outline-none" placeholder="0.0000">
                        </div>
                    </div>
                </div>
                <p class="text-[9px] mt-8 leading-relaxed opacity-60 font-bold uppercase tracking-tighter">Required for the centralized platform distribution map.</p>
            </div>

            {{-- Save Action --}}
            <div class="pt-4">
                <button type="submit" class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest rounded-3xl shadow-xl shadow-indigo-200 dark:shadow-none transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-3">
                    <i class="fa-solid fa-rotate text-sm"></i>
                    Sync Configuration
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    document.getElementById('primaryColorPicker').addEventListener('input', function(e) {
        document.getElementById('primaryColorText').value = e.target.value.toUpperCase();
    });
</script>
@endsection
