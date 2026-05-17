@extends('layouts.admin')

@section('title', __('hr.hire_employee'))
@section('page_title', __('hr.hire_employee'))

@section('content')
<div class="mb-8 flex items-center justify-between">
    <a href="{{ route('admin.hr.employees.index') }}" class="group text-slate-500 hover:text-primary text-sm font-black transition-all flex items-center gap-3 uppercase tracking-widest">
        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all border border-slate-100 dark:border-slate-700">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        {{ __('common.back') }}
    </a>
</div>

<form action="{{ route('admin.hr.employees.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Main Form Area --}}
        <div class="flex-1 space-y-8">
            {{-- Account Information --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('common.account_info') }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">{{ __('hr.onboard_employee_desc') }}</p>
                </div>
                <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.name') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                        @error('name') <p class="text-rose-500 text-[10px] font-black uppercase tracking-widest mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.email') }} <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                        @error('email') <p class="text-rose-500 text-[10px] font-black uppercase tracking-widest mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.password') }} <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.confirm_password') }} <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                    </div>
                </div>
            </div>

            {{-- Employment Details --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('hr.employment_details') }}</h3>
                </div>
                <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.branch') }} <span class="text-rose-500">*</span></label>
                        <select name="branch_id" id="branch_select" required 
                                class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                            <option value="">{{ __('common.select') }}</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('common.department') }} <span class="text-rose-500">*</span></label>
                        <select name="department_id" id="dept_select" required 
                                class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                            <option value="">{{ __('common.select') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" data-branch="{{ $dept->branch_id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.job_title') }} <span class="text-rose-500">*</span></label>
                        <select name="job_title_id" id="job_title_select" required 
                                class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                            <option value="">{{ __('common.select') }}</option>
                            @foreach($jobTitles as $jt)
                                <option value="{{ $jt->id }}" data-department="{{ $jt->department_id }}" {{ old('job_title_id') == $jt->id ? 'selected' : '' }}>{{ $jt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.national_id') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="national_id" value="{{ old('national_id') }}" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.employment_type') }} <span class="text-rose-500">*</span></label>
                        <select name="employment_type" required 
                                class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                            <option value="full_time" {{ old('employment_type') == 'full_time' ? 'selected' : '' }}>{{ __('hr.full_time') }}</option>
                            <option value="part_time" {{ old('employment_type') == 'part_time' ? 'selected' : '' }}>{{ __('hr.part_time') }}</option>
                            <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>{{ __('hr.contract') }}</option>
                            <option value="seasonal" {{ old('employment_type') == 'seasonal' ? 'selected' : '' }}>{{ __('hr.seasonal') }}</option>
                        </select>
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.hire_date') }} <span class="text-rose-500">*</span></label>
                        <input type="date" name="hire_date" value="{{ old('hire_date', date('Y-m-d')) }}" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                    </div>
                </div>
            </div>

            {{-- Compensation --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-10 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('hr.compensation') }}</h3>
                </div>
                <div class="p-10 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.base_salary') }} <span class="text-rose-500">*</span></label>
                            <input type="number" name="base_salary" value="{{ old('base_salary') }}" required step="0.01" 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.salary_currency') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="salary_currency" value="{{ old('salary_currency', 'USD') }}" required maxlength="3" 
                                   class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all shadow-sm uppercase">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.salary_cycle') }} <span class="text-rose-500">*</span></label>
                            <select name="salary_cycle" required 
                                    class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                                <option value="monthly">{{ __('hr.monthly') }}</option>
                                <option value="biweekly">{{ __('hr.biweekly') }}</option>
                                <option value="weekly">{{ __('hr.weekly') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="p-8 rounded-[2rem] bg-slate-50 dark:bg-slate-900/50 border-2 border-dashed border-slate-200 dark:border-slate-700 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('hr.bank_name') }}</label>
                            <input type="text" name="bank_account_details[bank]" value="{{ old('bank_account_details.bank') }}" required 
                                   class="w-full rounded-2xl border-2 border-white dark:border-slate-700 bg-white dark:bg-slate-800 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary shadow-sm">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('hr.iban') }}</label>
                            <input type="text" name="bank_account_details[iban]" value="{{ old('bank_account_details.iban') }}" required 
                                   class="w-full rounded-2xl border-2 border-white dark:border-slate-700 bg-white dark:bg-slate-800 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar: Photo & Emergency --}}
        <div class="w-full lg:w-96 space-y-8">
            {{-- Profile Photo --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 text-center space-y-8">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">{{ __('hr.profile_photo') }}</label>
                
                <div x-data="{ photoName: null, photoPreview: null, fileSizeError: false }" class="space-y-6">
                    <input type="file" name="profile_photo" class="hidden" x-ref="photo" 
                        @change="
                            const file = $event.target.files[0];
                            if (file) {
                                if (file.size > 2 * 1024 * 1024) {
                                    fileSizeError = true;
                                    $event.target.value = '';
                                    photoPreview = null;
                                    return;
                                }
                                fileSizeError = false;
                                photoName = file.name;
                                const reader = new FileReader();
                                reader.onload = (e) => { photoPreview = e.target.result; };
                                reader.readAsDataURL(file);
                            }
                        ">
                    
                    <div class="relative inline-block group">
                        <div class="w-48 h-48 rounded-[3rem] bg-slate-50 dark:bg-slate-900 border-4 border-dashed border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden transition-all group-hover:border-primary/50 group-hover:bg-primary/5"
                             :class="fileSizeError ? 'border-rose-500 bg-rose-50' : ''">
                            <template x-if="!photoPreview">
                                <div class="text-center space-y-2">
                                    <i class="fa-solid fa-camera-retro text-4xl text-slate-300"></i>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('common.upload') }}</p>
                                </div>
                            </template>
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <button type="button" @click="$refs.photo.click()" class="absolute -bottom-4 -right-4 w-14 h-14 bg-primary text-white rounded-[1.5rem] shadow-xl border-8 border-white dark:border-slate-800 flex items-center justify-center hover:bg-black hover:scale-110 transition-all active:scale-95">
                            <i class="fa-solid fa-plus text-lg"></i>
                        </button>
                    </div>

                    <div class="space-y-1">
                        <template x-if="fileSizeError">
                            <p class="text-rose-500 text-[10px] font-black uppercase tracking-widest animate-bounce">
                                <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ __('hr.file_too_large_max_2mb') }}
                            </p>
                        </template>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ __('hr.allowed_photo_types') }}</p>
                    </div>
                </div>
            </div>

            {{-- Emergency Contact --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-8">
                <div class="flex items-center gap-4 pb-6 border-b border-slate-50 dark:border-slate-700">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest">{{ __('hr.emergency_contact') }}</h4>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.emergency_contact_name') }}</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary shadow-sm">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.emergency_contact_phone') }}</label>
                        <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" required 
                               class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary shadow-sm">
                    </div>
                </div>
            </div>

            {{-- Bio --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-700 p-10 space-y-4">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('hr.bio') }}</label>
                <textarea name="bio" rows="4" placeholder="{{ __('hr.professional_summary_placeholder') }}" 
                          class="w-full rounded-2xl border-2 border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 px-6 py-4 text-sm font-bold text-slate-900 dark:text-white focus:ring-primary focus:border-primary transition-all resize-none">{{ old('bio') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit" class="w-full bg-primary hover:bg-black text-white py-6 rounded-[2rem] text-xs font-black uppercase tracking-[0.2em] transition-all shadow-xl shadow-primary/20 hover:scale-105 active:scale-95 flex items-center justify-center gap-3">
                <i class="fa-solid fa-user-check"></i>
                {{ __('hr.onboard_employee') }}
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const branchSelect = document.getElementById('branch_select');
        const deptSelect = document.getElementById('dept_select');
        const jobTitleSelect = document.getElementById('job_title_select');
        
        const allDepts = Array.from(deptSelect.options);
        const allJobTitles = Array.from(jobTitleSelect.options);

        function filterDepts() {
            const branchId = branchSelect.value;
            deptSelect.innerHTML = '';
            deptSelect.appendChild(allDepts[0]); // Keep 'Select' option
            
            allDepts.slice(1).forEach(opt => {
                if (!branchId || opt.dataset.branch === branchId) {
                    deptSelect.appendChild(opt);
                }
            });
            filterJobTitles();
        }

        function filterJobTitles() {
            const deptId = deptSelect.value;
            jobTitleSelect.innerHTML = '';
            jobTitleSelect.appendChild(allJobTitles[0]); // Keep 'Select' option
            
            allJobTitles.slice(1).forEach(opt => {
                if (!deptId || opt.dataset.department === deptId) {
                    jobTitleSelect.appendChild(opt);
                }
            });
        }

        branchSelect.addEventListener('change', filterDepts);
        deptSelect.addEventListener('change', filterJobTitles);

        // Initial filter on load
        filterDepts();
    });
</script>
@endpush
@endsection
