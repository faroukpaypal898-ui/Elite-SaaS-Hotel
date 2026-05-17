@extends('layouts.admin')

@section('page_title', __('common.edit') . ' ' . __('common.department'))

@section('content')
<div class="mb-8 flex items-center justify-between">
    <a href="{{ route('admin.hr.departments.index') }}" class="group text-slate-500 hover:text-primary text-sm font-black transition-all flex items-center gap-3 uppercase tracking-widest">
        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all border border-slate-100 dark:border-slate-700">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        {{ __('common.back') }}
    </a>
</div>

<div class="w-full">
    <form action="{{ route('admin.hr.departments.update', $department) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Main Form Body --}}
            <div class="flex-1 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.edit') }}: {{ $department->name }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('hr.update_department_desc') }}</p>
                    </div>
                    
                    <div class="p-10 space-y-8">
                        {{-- Department Name --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.department_name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $department->name) }}" required 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all"
                                   placeholder="{{ __('hr.eg_it_department') }}">
                            @error('name') <span class="text-rose-500 text-[10px] font-black uppercase tracking-widest mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Description --}}
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.description') }}</label>
                            <textarea name="description" rows="6" 
                                      class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all">{{ old('description', $department->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar Settings --}}
            <div class="w-full lg:w-96 space-y-8">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-8">
                    
                    {{-- Branch Selection --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.branch') }} <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select name="branch_id" required 
                                    class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none">
                                <option value="">{{ __('common.select') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $department->branch_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 ltr:right-6 rtl:left-6 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                        @error('branch_id') <p class="text-rose-500 text-[10px] font-black uppercase mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Color --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.brand_color') }}</label>
                        <div class="flex items-center gap-4">
                            <input type="color" name="color" value="{{ old('color', $department->color ?? '#4f46e5') }}" 
                                   class="h-14 w-20 p-1 rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-900 cursor-pointer transition-all hover:scale-105">
                            <div class="text-[10px] text-slate-400 font-bold italic leading-tight">{{ __('hr.choose_distinct_color') }}</div>
                        </div>
                    </div>

                    {{-- Icon (FontAwesome class) --}}
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.icon_fa') }}</label>
                        <div class="flex flex-col gap-4">
                            <div class="w-full h-32 border-2 border-slate-100 dark:border-slate-700 rounded-3xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-4xl shadow-inner" style="color: {{ $department->color ?? '#4f46e5' }}">
                                <i id="icon-preview" class="fa-solid {{ old('icon', $department->icon ?? 'fa-sitemap') }}"></i>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 ltr:left-6 rtl:right-6 flex items-center text-slate-400">
                                    <i class="fa-solid fa-icons"></i>
                                </span>
                                <input type="text" name="icon" id="icon-input" value="{{ old('icon', $department->icon ?? 'fa-sitemap') }}" 
                                       class="w-full ltr:pl-12 rtl:pr-12 rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all text-center">
                            </div>
                        </div>
                    </div>

                    {{-- Status Toggle --}}
                    <div class="pt-6 border-t border-slate-50 dark:border-slate-700">
                        <label class="flex items-center cursor-pointer group w-full justify-between">
                            <div class="flex-1">
                                <span class="block text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">{{ __('common.status') }}</span>
                                <span class="block text-[9px] text-slate-400 font-bold mt-0.5">{{ __('hr.only_active_dept_desc') }}</span>
                            </div>
                            <div class="relative">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only" {{ $department->is_active ? 'checked' : '' }}>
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
                            <i class="fa-solid fa-save"></i> {{ __('common.update') }}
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
        if(!val.includes('fa-')) val = 'fa-sitemap';
        document.getElementById('icon-preview').className = 'fa-solid ' + val;
    });
</script>
@endsection
