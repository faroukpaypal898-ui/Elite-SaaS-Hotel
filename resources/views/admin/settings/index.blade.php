@extends('layouts.admin')

@section('title', __('settings.system_settings'))
@section('page_title', __('settings.system_settings'))

@section('content')
<div class="space-y-10">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('settings.system_settings') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('settings.system_settings_desc') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-400 shadow-sm">
                <i class="fa-solid fa-gear animate-spin-slow"></i>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="flex flex-col lg:flex-row gap-10">
            {{-- Sidebar Tabs --}}
            <div class="w-full lg:w-72 space-y-2">
                @foreach($settings as $group => $items)
                    <button type="button" 
                            onclick="showTab('{{ $group }}')" 
                            class="tab-btn w-full flex items-center justify-between px-6 py-4 rounded-2xl text-sm font-black uppercase tracking-widest transition-all group {{ $loop->first ? 'bg-primary text-white shadow-xl shadow-primary/20' : 'text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-900' }}" 
                            id="tab-{{ $group }}-btn">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid {{ $group == 'general' ? 'fa-sliders' : ($group == 'seo' ? 'fa-magnifying-glass-chart' : ($group == 'contact' ? 'fa-address-book' : 'fa-cog')) }} text-[10px]"></i>
                            {{ __('settings.' . $group) ?? ucfirst($group) }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[10px] opacity-0 group-hover:opacity-100 transition-all rtl:rotate-180"></i>
                    </button>
                @endforeach

                <div class="pt-10 mt-10 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" class="w-full bg-slate-900 dark:bg-slate-700 hover:bg-black text-white py-5 rounded-2xl text-xs font-black uppercase tracking-[0.2em] transition-all shadow-xl active:scale-95 flex items-center justify-center gap-3">
                        <i class="fa-solid fa-cloud-arrow-up"></i> {{ __('settings.sync_changes') }}
                    </button>
                </div>
            </div>

            {{-- Tab Content --}}
            <div class="flex-1 bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden min-h-[600px]">
                @foreach($settings as $group => $groupSettings)
                    <div id="tab-{{ $group }}" class="tab-content {{ $loop->first ? '' : 'hidden' }} p-10 space-y-10 animate-in fade-in slide-in-from-right-4 duration-500">
                        <div class="flex items-center gap-4 pb-6 border-b border-slate-50 dark:border-slate-700">
                            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center text-xl shadow-inner shadow-primary/20">
                                <i class="fa-solid {{ $group == 'general' ? 'fa-sliders' : ($group == 'seo' ? 'fa-magnifying-glass-chart' : ($group == 'contact' ? 'fa-address-book' : 'fa-cog')) }}"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('settings.' . $group) ?? $group }} {{ __('settings.settings_suffix') }}</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">{{ __('settings.configure_group_desc') }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-10">
                            @foreach($groupSettings as $setting)
                                <div class="space-y-4">
                                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ $setting->display_name }}</label>
                                    
                                    @if($setting->type === 'text')
                                        <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" 
                                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                                    @elseif($setting->type === 'textarea')
                                        <textarea name="{{ $setting->key }}" rows="4" 
                                                  class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm resize-none">{{ $setting->value }}</textarea>
                                    @elseif($setting->type === 'color')
                                        <div class="flex items-center gap-6">
                                            <div class="relative w-20 h-16 rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 overflow-hidden shadow-sm">
                                                <input type="color" name="{{ $setting->key }}" value="{{ $setting->value }}" class="absolute -inset-2 w-24 h-20 cursor-pointer">
                                            </div>
                                            <input type="text" value="{{ $setting->value }}" class="flex-1 rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/20 dark:bg-slate-900/20 px-6 py-4 text-sm font-mono font-black text-slate-400" readonly>
                                        </div>
                                    @elseif($setting->type === 'toggle')
                                        <label class="flex items-center cursor-pointer group w-fit gap-6">
                                            <div class="relative">
                                                <input type="hidden" name="{{ $setting->key }}" value="0">
                                                <input type="checkbox" name="{{ $setting->key }}" value="1" {{ $setting->value == '1' ? 'checked' : '' }} class="sr-only">
                                                <div class="block bg-slate-200 dark:bg-slate-700 w-16 h-9 rounded-full transition-all group-hover:bg-slate-300 dark:group-hover:bg-slate-600"></div>
                                                <div class="dot absolute ltr:left-1 rtl:right-1 top-1 bg-white w-7 h-7 rounded-full transition-all shadow-md flex items-center justify-center">
                                                    <i class="fa-solid fa-check text-[10px] text-emerald-500 opacity-0 transition-opacity"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('settings.enable_prefix') }} {{ $setting->display_name }}</span>
                                                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ __('settings.toggle_hint') }}</span>
                                            </div>
                                        </label>
                                    @elseif($setting->type === 'file')
                                        <div class="flex flex-col md:flex-row items-center gap-8 p-8 rounded-[2rem] border-2 border-dashed border-slate-100 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/30 group">
                                            <div class="relative w-32 h-32 rounded-[2rem] overflow-hidden border-4 border-white dark:border-slate-800 bg-white dark:bg-slate-800 shadow-xl group-hover:scale-105 transition-transform duration-500">
                                                <img src="{{ asset($setting->value) }}" id="preview-{{ $setting->key }}" class="w-full h-full object-contain" alt="Current">
                                            </div>
                                            <div class="flex-1 space-y-4 w-full">
                                                <div class="relative overflow-hidden inline-block w-full">
                                                    <button type="button" class="w-full md:w-auto bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 text-slate-600 dark:text-slate-300 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:border-primary hover:text-primary transition-all shadow-sm">
                                                        <i class="fa-solid fa-image mr-2"></i> {{ __('common.upload') }}
                                                    </button>
                                                    <input type="file" name="{{ $setting->key }}" onchange="previewImage(this, 'preview-{{ $setting->key }}')" class="absolute inset-0 opacity-0 cursor-pointer">
                                                </div>
                                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ __('settings.image_hint') }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>

<style>
    input:checked ~ .block { background-color: #10b981; }
    [dir="ltr"] input:checked ~ .dot { transform: translateX(1.75rem); }
    [dir="rtl"] input:checked ~ .dot { transform: translateX(-1.75rem); }
    input:checked ~ .dot i { opacity: 1; }
    
    .animate-spin-slow { animation: spin 8s linear infinite; }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>

<script>
    function showTab(groupId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById('tab-' + groupId).classList.remove('hidden');
        
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('bg-primary', 'text-white', 'shadow-xl', 'shadow-primary/20');
            el.classList.add('text-slate-400', 'hover:bg-slate-50', 'dark:hover:bg-slate-900');
        });

        const btn = document.getElementById('tab-' + groupId + '-btn');
        btn.classList.add('bg-primary', 'text-white', 'shadow-xl', 'shadow-primary/20');
        btn.classList.remove('text-slate-400', 'hover:bg-slate-50', 'dark:hover:bg-slate-900');
    }

    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
