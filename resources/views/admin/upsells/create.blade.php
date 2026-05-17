@extends('layouts.admin')

@section('title', __('upsells.create_upsell'))
@section('page_title', __('upsells.create_upsell'))

@section('content')
<div class="mb-8 flex items-center justify-between">
    <a href="{{ route('admin.upsells.index') }}" class="group text-slate-500 hover:text-primary text-sm font-black transition-all flex items-center gap-3 uppercase tracking-widest">
        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all border border-slate-100 dark:border-slate-700">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        {{ __('common.back') }}
    </a>
</div>

<div class="w-full">
    <form action="{{ route('admin.upsells.store') }}" method="POST">
        @csrf
        
        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Main Form Body --}}
            <div class="flex-1 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('upsells.service_details') }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('upsells.upsells_desc') }}</p>
                    </div>
                    
                    <div class="p-10 space-y-8">
                        {{-- Service Name --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('upsells.service_name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all placeholder:text-slate-300 dark:placeholder:text-slate-600"
                                   placeholder="{{ __('upsells.service_name') }}">
                            @error('name') <span class="text-rose-500 text-[10px] font-black uppercase tracking-widest mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Description --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('upsells.service_desc') }} <span class="text-rose-500">*</span></label>
                            <textarea name="description" rows="6" required 
                                      class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all placeholder:text-slate-300 dark:placeholder:text-slate-600"
                                      placeholder="{{ __('upsells.description_compelling') }}">{{ old('description') }}</textarea>
                            <p class="text-[10px] text-slate-400 font-bold italic">{{ __('upsells.description_compelling') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar Settings --}}
            <div class="w-full lg:w-96 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-8">
                    {{-- Price --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('upsells.service_price') }} <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 ltr:left-6 rtl:right-6 flex items-center text-slate-400 font-black">$</span>
                            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 ltr:pl-12 rtl:pr-12 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all">
                        </div>
                    </div>

                    {{-- Pricing Type --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('upsells.pricing_type') ?? 'Pricing Type' }} <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select name="pricing_type" required 
                                    class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none">
                                <option value="once" @if(old('pricing_type') == 'once') selected @endif>{{ __('upsells.once') ?? 'Per Stay (Once)' }}</option>
                                <option value="per_night" @if(old('pricing_type') == 'per_night') selected @endif>{{ __('upsells.per_night') ?? 'Per Night' }}</option>
                                <option value="per_person" @if(old('pricing_type') == 'per_person') selected @endif>{{ __('upsells.per_person') ?? 'Per Person' }}</option>
                            </select>
                            <div class="absolute inset-y-0 ltr:right-6 rtl:left-6 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('upsells.service_category') }} <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select name="category" required 
                                    class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none">
                                <option value="experiences" @if(old('category') == 'experiences') selected @endif>{{ __('upsells.experiences') }}</option>
                                <option value="dining" @if(old('category') == 'dining') selected @endif>{{ __('upsells.dining') }}</option>
                                <option value="wellness" @if(old('category') == 'wellness') selected @endif>{{ __('upsells.wellness') }}</option>
                                <option value="transport" @if(old('category') == 'transport') selected @endif>{{ __('upsells.transport') }}</option>
                            </select>
                            <div class="absolute inset-y-0 ltr:right-6 rtl:left-6 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Icon Selector --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('upsells.fa_icon_class') }}</label>
                        <div class="flex flex-col gap-4">
                            <div class="w-full h-32 border-2 border-slate-100 dark:border-slate-700 rounded-3xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-4xl text-primary shadow-inner">
                                <i id="icon-preview" class="fa-solid fa-gift"></i>
                            </div>
                            <input type="text" name="icon" id="icon-input" value="{{ old('icon', 'fa-gift') }}" 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all text-center"
                                   placeholder="e.g. fa-car-side">
                        </div>
                        <p class="text-[10px] text-slate-400 font-bold italic text-center">{!! __('upsells.icon_search_hint') !!}</p>
                    </div>

                    {{-- Toggle Switch for Availability --}}
                    <div class="pt-6 border-t border-slate-50 dark:border-slate-700">
                        <label class="flex items-center cursor-pointer group w-full justify-between">
                            <div class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                                {{ __('upsells.available_guests') }}
                            </div>
                            <div class="relative">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only" checked>
                                <div class="block bg-slate-200 dark:bg-slate-700 w-16 h-9 rounded-full transition-all group-hover:bg-slate-300 dark:group-hover:bg-slate-600"></div>
                                <div class="dot absolute ltr:left-1 rtl:right-1 top-1 bg-white w-7 h-7 rounded-full transition-all shadow-md flex items-center justify-center">
                                    <i class="fa-solid fa-check text-[10px] text-emerald-500 opacity-0 transition-opacity"></i>
                                </div>
                            </div>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="pt-6 border-t border-slate-50 dark:border-slate-700">
                        <button type="submit" class="w-full bg-primary hover:bg-black text-white py-5 rounded-2xl text-xs font-black uppercase tracking-[0.2em] transition-all shadow-xl shadow-primary/20 hover:scale-105 active:scale-95 flex items-center justify-center gap-3">
                            <i class="fa-solid fa-save"></i> {{ __('upsells.save_service') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    input:checked ~ .block { background-color: #10b981; }
    [dir="ltr"] input:checked ~ .dot { transform: translateX(1.75rem); }
    [dir="rtl"] input:checked ~ .dot { transform: translateX(-1.75rem); }
    input:checked ~ .dot i { opacity: 1; }
</style>

<script>
    document.getElementById('icon-input').addEventListener('input', function(e) {
        let val = e.target.value.trim();
        if(!val.includes('fa-')) val = 'fa-gift';
        document.getElementById('icon-preview').className = 'fa-solid ' + val;
    });
</script>
@endsection
