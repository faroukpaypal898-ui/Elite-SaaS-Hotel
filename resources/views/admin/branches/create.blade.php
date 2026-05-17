@extends('layouts.admin')

@section('title', __('branches.add_new_branch'))
@section('page_title', __('branches.create_branch'))

@section('content')
<div class="mb-8 flex items-center justify-between">
    <a href="{{ route('admin.branches.index') }}" class="group text-slate-500 hover:text-primary text-sm font-black transition-all flex items-center gap-3 uppercase tracking-widest">
        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all border border-slate-100 dark:border-slate-700">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        {{ __('common.back') }}
    </a>
</div>

<div class="w-full">
    <form action="{{ route('admin.branches.store') }}" method="POST">
        @csrf
        
        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Main Form Body --}}
            <div class="flex-1 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('branches.branch_details') }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('branches.branch_desc') }}</p>
                    </div>
                    
                    <div class="p-10 space-y-8">
                        {{-- Branch Name --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('branches.branch_name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm"
                                   placeholder="{{ __('branches.branch_name_placeholder') }}">
                            @error('name') <span class="text-rose-500 text-[10px] font-black uppercase tracking-widest mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Address --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.address') }}</label>
                            <textarea name="address" rows="6" 
                                      class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all"
                                      placeholder="{{ __('branches.address_placeholder') }}">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar Settings --}}
            <div class="w-full lg:w-96 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-8">
                    
                    {{-- City --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.city') }}</label>
                        <input type="text" name="city" value="{{ old('city') }}" 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all"
                               placeholder="{{ __('branches.city_placeholder') }}">
                    </div>

                    {{-- Phone --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.phone') }}</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all"
                               placeholder="{{ __('branches.phone_placeholder') }}">
                    </div>

                    {{-- Email --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.email') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all"
                               placeholder="{{ __('branches.email_placeholder') }}">
                    </div>

                    {{-- Status Toggle --}}
                    <div class="pt-6 border-t border-slate-50 dark:border-slate-700">
                        <label class="flex items-center cursor-pointer group w-full justify-between">
                            <div class="flex-1">
                                <span class="block text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">{{ __('common.status') }}</span>
                                <span class="block text-[9px] text-slate-400 font-bold mt-0.5">{{ __('branches.active_branch') }}</span>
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
                            <i class="fa-solid fa-save"></i> {{ __('branches.create_branch') }}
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
@endsection
