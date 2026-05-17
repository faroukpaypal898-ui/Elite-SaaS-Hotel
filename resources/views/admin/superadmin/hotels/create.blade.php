@extends('layouts.superadmin')

@section('title', 'Add New Hotel')
@section('page_title', 'Add Hotel')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('superadmin.hotels.index') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold transition">
        <i class="fa-solid fa-arrow-left mr-1"></i> Back to Hotels
    </a>
</div>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 p-8">
    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">Hotel Details</h3>
    
    <form action="{{ route('superadmin.hotels.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Hotel Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Subdomain (e.g. rixos) *</label>
                <div class="flex">
                    <input type="text" name="subdomain" value="{{ old('subdomain') }}" required placeholder="hotelname" class="flex-1 rounded-l-lg border-r-0 border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                    <span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-800 text-slate-500 text-sm">
                        .{{ env('APP_DOMAIN', 'ourplatform.com') }}
                    </span>
                </div>
                @error('subdomain') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Primary Color</label>
                <div class="flex items-center gap-3">
                    <input type="color" name="primary_color" value="{{ old('primary_color', '#C9A96E') }}" class="h-10 w-14 rounded cursor-pointer border-0 p-0">
                    <input type="text" value="{{ old('primary_color', '#C9A96E') }}" class="flex-1 rounded-lg border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700/50 text-slate-500 font-mono text-sm" disabled>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Theme</label>
                <select name="theme_name" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="default" @if(old('theme_name') == 'default') selected @endif>Default (Glassmorphism)</option>
                    @foreach(['light-demo', 'dark-demo', 'light-sidebar-demo', 'dark-sidebar-demo', 'light-togglemenu-demo', 'dark-togglemenu-demo', 'light2-demo'] as $theme)
                        <option value="{{ $theme }}" @if(old('theme_name') == $theme) selected @endif>{{ Str::title(str_replace('-', ' ', $theme)) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Subscription Plan</label>
                <select name="subscription_plan_id" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- No Plan (Free/Manual) --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" @if(old('subscription_plan_id') == $plan->id) selected @endif>
                            {{ $plan->name }} (${{ $plan->price_monthly }}/mo)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Subscription Status</label>
                <select name="subscription_status" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="trial" @if(old('subscription_status') == 'trial') selected @endif>Trial</option>
                    <option value="active" @if(old('subscription_status') == 'active') selected @endif>Active</option>
                    <option value="suspended" @if(old('subscription_status') == 'suspended') selected @endif>Suspended</option>
                    <option value="expired" @if(old('subscription_status') == 'expired') selected @endif>Expired</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Address</label>
                <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Country</label>
                <input type="text" name="country" value="{{ old('country') }}" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Timezone</label>
                <select name="timezone" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="UTC" @if(old('timezone') == 'UTC') selected @endif>UTC</option>
                    <option value="Europe/London" @if(old('timezone') == 'Europe/London') selected @endif>Europe/London</option>
                    <option value="Asia/Dubai" @if(old('timezone') == 'Asia/Dubai') selected @endif>Asia/Dubai</option>
                    <!-- Add more as needed -->
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Currency (3 Letters)</label>
                <input type="text" name="currency" value="{{ old('currency', 'USD') }}" maxlength="3" class="w-full rounded-lg border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 uppercase">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-lg hover:bg-emerald-700 transition font-bold shadow-sm">
                <i class="fa-solid fa-save mr-2"></i> Create Hotel
            </button>
        </div>
    </form>
</div>

<script>
    document.querySelector('input[name="primary_color"]').addEventListener('input', function(e) {
        this.nextElementSibling.value = e.target.value.toUpperCase();
    });
</script>
@endsection
