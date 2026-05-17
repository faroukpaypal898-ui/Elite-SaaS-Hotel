@extends('layouts.admin')

@section('title', __('hotel.hotel_branding'))
@section('page_title', __('hotel.my_hotel'))

@section('content')
<div class="w-full">
    
    <form action="{{ route('admin.my-hotel.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Branding Card --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="bg-gradient-to-r from-primary to-primary-hover p-8 text-white">
                <h3 class="text-xl font-bold">{{ __('hotel.identity_branding') }}</h3>
                <p class="text-white/80 text-sm mt-1">{{ __('hotel.branding_desc') }}</p>
            </div>
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Logo Upload --}}
                <div class="space-y-4">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('hotel.hotel_logo') }}</label>
                    <div class="flex items-center space-x-6">
                        <div class="shrink-0">
                            @if($hotel->logo)
                                <img id="logo-preview" class="h-20 w-20 object-contain rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-2" src="{{ asset($hotel->logo) }}" alt="Current logo" />
                            @else
                                <div id="logo-placeholder" class="h-20 w-20 rounded-xl bg-slate-100 dark:bg-slate-900 border-2 border-dashed border-slate-300 dark:border-slate-700 flex items-center justify-center text-slate-400">
                                    <i class="fa-solid fa-image text-2xl"></i>
                                </div>
                            @endif
                        </div>
                        <label class="block">
                            <span class="sr-only">{{ __('hotel.choose_logo') }}</span>
                            <input type="file" name="logo" class="block w-full text-sm text-slate-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-primary/10 file:text-primary
                                hover:file:bg-primary/20 transition cursor-pointer"
                                onchange="previewImage(event)" />
                        </label>
                    </div>
                    <p class="text-[10px] text-slate-400">{{ __('hotel.logo_hint') }}</p>
                </div>

                {{-- Color Picker --}}
                <div class="space-y-4">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('hotel.color_override') }}</label>
                    <div class="flex items-center space-x-4">
                        <input type="color" name="primary_color" value="{{ old('primary_color', $hotel->primary_color ?? '#4f46e5') }}" 
                            class="h-12 w-24 rounded-lg border-2 border-slate-200 dark:border-slate-700 bg-white cursor-pointer" />
                        <div class="text-sm font-mono text-slate-500 uppercase">{{ $hotel->primary_color ?? '#4f46e5' }}</div>
                    </div>
                </div>

                {{-- Theme Preset selection --}}
                <div class="md:col-span-2 space-y-4 pt-4 border-t border-slate-50 dark:border-slate-700">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-4">{{ __('hotel.theme_preset') }}</label>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($themes as $theme)
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="theme_name" value="{{ $theme->slug }}" {{ $hotel->theme_name == $theme->slug ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-4 rounded-2xl border-2 border-slate-100 dark:border-slate-700 peer-checked:border-primary peer-checked:bg-primary/5 transition-all">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-black text-slate-800 dark:text-white">{{ $theme->name }}</span>
                                    <div class="w-2 h-2 rounded-full {{ $hotel->theme_name == $theme->slug ? 'bg-primary' : 'bg-slate-200' }}"></div>
                                </div>
                                <div class="flex gap-1">
                                    <div class="w-full h-1.5 rounded-full" style="background-color: {{ $theme->primary_color }}"></div>
                                    <div class="w-1/3 h-1.5 rounded-full" style="background-color: {{ $theme->secondary_color }}"></div>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        {{-- Basic Information Card --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-100 dark:border-slate-700 p-8">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-6 border-b border-slate-50 dark:border-slate-700 pb-4">{{ __('hotel.hotel_info') }}</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-600 dark:text-slate-400 ml-1">{{ __('common.name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $hotel->name) }}" 
                        class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl p-4 focus:ring-2 focus:ring-primary transition-all" required>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-600 dark:text-slate-400 ml-1">{{ __('common.email') }}</label>
                    <input type="email" name="email" value="{{ old('email', $hotel->email) }}" 
                        class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl p-4 focus:ring-2 focus:ring-primary transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-600 dark:text-slate-400 ml-1">{{ __('common.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $hotel->phone) }}" 
                        class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl p-4 focus:ring-2 focus:ring-primary transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-600 dark:text-slate-400 ml-1">{{ __('common.currency') }}</label>
                    <select name="currency" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl p-4 focus:ring-2 focus:ring-primary transition-all">
                        <option value="USD" {{ $hotel->currency == 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="EUR" {{ $hotel->currency == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                        <option value="EGP" {{ $hotel->currency == 'EGP' ? 'selected' : '' }}>EGP (E£)</option>
                    </select>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-sm font-bold text-slate-600 dark:text-slate-400 ml-1">{{ __('common.address') }}</label>
                    <input type="text" name="address" value="{{ old('address', $hotel->address) }}" 
                        class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl p-4 focus:ring-2 focus:ring-primary transition-all">
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end space-x-4 pt-4">
            <button type="submit" class="px-10 py-4 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/30 hover:scale-105 active:scale-95 transition-all">
                {{ __('hotel.save_changes') }}
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('logo-preview');
            const placeholder = document.getElementById('logo-placeholder');
            
            if (preview) {
                preview.src = reader.result;
            } else if (placeholder) {
                const img = document.createElement('img');
                img.id = 'logo-preview';
                img.className = 'h-20 w-20 object-contain rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-2';
                img.src = reader.result;
                placeholder.replaceWith(img);
            }
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush
@endsection
