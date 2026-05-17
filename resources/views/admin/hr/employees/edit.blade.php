@extends('layouts.admin')

@section('title', __('common.edit') . ' ' . __('common.employee') . ' - ' . $employee->user->name)
@section('page_title', __('hr.update_profile'))

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.hr.employees.index') }}" class="text-slate-500 hover:text-primary transition flex items-center gap-2 mb-2 text-sm font-medium">
        <i class="fa-solid fa-arrow-left"></i>
        <span>{{ __('common.back') }}</span>
    </a>
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white">{{ __('common.edit') }} {{ __('hr.employee_profile') }}: {{ $employee->user->name }}</h2>
</div>

<form action="{{ route('admin.hr.employees.update', $employee) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Basic Info & User Account -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-300">{{ __('common.account_info') }}</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('common.name') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $employee->user->name) }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                        @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('common.email') }} <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $employee->user->email) }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                        @error('email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="p-4 bg-amber-50 dark:bg-amber-900/10 text-amber-700 dark:text-amber-400 text-xs mx-6 mb-6 rounded-xl border border-amber-100 dark:border-amber-900/30">
                    <i class="fa-solid fa-circle-info mr-1"></i> {{ __('hr.password_change_notice') }}
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-300">{{ __('hr.employment_details') }}</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('common.branch') }} <span class="text-rose-500">*</span></label>
                        <select name="branch_id" id="branch_select" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('common.department') }} <span class="text-rose-500">*</span></label>
                        <select name="department_id" id="dept_select" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" data-branch="{{ $dept->branch_id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.job_title') }} <span class="text-rose-500">*</span></label>
                        <select name="job_title_id" id="job_title_select" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                            @foreach($jobTitles as $jt)
                                <option value="{{ $jt->id }}" data-department="{{ $jt->department_id }}" {{ old('job_title_id', $employee->user->job_title_id) == $jt->id ? 'selected' : '' }}>{{ $jt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.national_id') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="national_id" value="{{ old('national_id', $employee->national_id) }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.employment_type') }} <span class="text-rose-500">*</span></label>
                        <select name="employment_type" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                            <option value="full_time" {{ old('employment_type', $employee->employment_type) == 'full_time' ? 'selected' : '' }}>{{ __('hr.full_time') }}</option>
                            <option value="part_time" {{ old('employment_type', $employee->employment_type) == 'part_time' ? 'selected' : '' }}>{{ __('hr.part_time') }}</option>
                            <option value="contract" {{ old('employment_type', $employee->employment_type) == 'contract' ? 'selected' : '' }}>{{ __('hr.contract') }}</option>
                            <option value="seasonal" {{ old('employment_type', $employee->employment_type) == 'seasonal' ? 'selected' : '' }}>{{ __('hr.seasonal') }}</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.hire_date') }} <span class="text-rose-500">*</span></label>
                        <input type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date->format('Y-m-d')) }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-300">{{ __('hr.compensation') }}</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.base_salary') }} <span class="text-rose-500">*</span></label>
                        <input type="number" name="base_salary" value="{{ old('base_salary', $employee->base_salary) }}" required step="0.01" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.salary_currency') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="salary_currency" value="{{ old('salary_currency', $employee->salary_currency) }}" required maxlength="3" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary uppercase">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.salary_cycle') }} <span class="text-rose-500">*</span></label>
                        <select name="salary_cycle" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                            <option value="monthly" {{ old('salary_cycle', $employee->salary_cycle) == 'monthly' ? 'selected' : '' }}>{{ __('hr.monthly') }}</option>
                            <option value="biweekly" {{ old('salary_cycle', $employee->salary_cycle) == 'biweekly' ? 'selected' : '' }}>{{ __('hr.biweekly') }}</option>
                            <option value="weekly" {{ old('salary_cycle', $employee->salary_cycle) == 'weekly' ? 'selected' : '' }}>{{ __('hr.weekly') }}</option>
                        </select>
                    </div>
                    <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 dark:bg-slate-900/30 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <div class="space-y-1">
                            <label class="block text-xs font-black uppercase text-slate-500">{{ __('hr.bank_name') }}</label>
                            <input type="text" name="bank_account_details[bank]" value="{{ old('bank_account_details.bank', $employee->bank_account_details['bank'] ?? '') }}" required class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-black uppercase text-slate-500">{{ __('hr.iban') }}</label>
                            <input type="text" name="bank_account_details[iban]" value="{{ old('bank_account_details.iban', $employee->bank_account_details['iban'] ?? '') }}" required class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Profile Photo & Emergency Contact -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-6 text-center">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-4 text-left">{{ __('hr.profile_photo') }}</label>
                    <div x-data="{ photoName: null, photoPreview: '{{ $employee->profile_photo ? asset('storage/' . $employee->profile_photo) : null }}', fileSizeError: false }" class="space-y-4">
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
                        
                        <div class="relative inline-block">
                            <div class="w-32 h-32 rounded-3xl bg-slate-100 dark:bg-slate-900 border-2 border-dashed border-slate-300 dark:border-slate-700 flex items-center justify-center overflow-hidden"
                                 :class="fileSizeError ? 'border-rose-500 bg-rose-50' : ''">
                                <template x-if="!photoPreview">
                                    <i class="fa-solid fa-camera text-3xl text-slate-400"></i>
                                </template>
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" class="w-full h-full object-cover">
                                </template>
                            </div>
                            <button type="button" @click="$refs.photo.click()" class="absolute -bottom-2 -right-2 w-10 h-10 bg-primary text-white rounded-xl shadow-lg border-4 border-white dark:border-slate-800 flex items-center justify-center hover:bg-primary-hover transition">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </button>
                        </div>
                        <template x-if="fileSizeError">
                            <p class="text-rose-500 text-xs font-bold mt-2">
                                <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ __('hr.file_too_large_max_2mb') }}
                            </p>
                        </template>
                        <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest" x-show="!fileSizeError">{{ __('hr.allowed_photo_types') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-300">{{ __('hr.emergency_contact') }}</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.emergency_contact_name') }}</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('hr.emergency_contact_phone') }}</label>
                        <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}" required class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-300">{{ __('hr.bio') }}</h3>
                </div>
                <div class="p-6">
                    <textarea name="bio" rows="4" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:ring-primary focus:border-primary">{{ old('bio', $employee->bio) }}</textarea>
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-primary hover:bg-primary-hover text-white rounded-2xl shadow-xl transition font-black uppercase tracking-[0.2em] flex items-center justify-center gap-3">
                <i class="fa-solid fa-save"></i>
                {{ __('hr.update_profile') }}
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
            const currentDeptId = deptSelect.value;
            deptSelect.innerHTML = '';
            
            let matchFound = false;
            allDepts.forEach(opt => {
                if (opt.dataset.branch === branchId) {
                    deptSelect.appendChild(opt);
                    if (opt.value === currentDeptId) matchFound = true;
                }
            });
            
            if (!matchFound && deptSelect.options.length > 0) {
                deptSelect.selectedIndex = 0;
            }
            filterJobTitles();
        }

        function filterJobTitles() {
            const deptId = deptSelect.value;
            const currentJtId = jobTitleSelect.value;
            jobTitleSelect.innerHTML = '';
            
            let matchFound = false;
            allJobTitles.forEach(opt => {
                if (opt.dataset.department === deptId) {
                    jobTitleSelect.appendChild(opt);
                    if (opt.value === currentJtId) matchFound = true;
                }
            });
            
            if (!matchFound && jobTitleSelect.options.length > 0) {
                jobTitleSelect.selectedIndex = 0;
            }
        }

        branchSelect.addEventListener('change', filterDepts);
        deptSelect.addEventListener('change', filterJobTitles);

        // Initial filter on load
        filterDepts();
    });
</script>
@endpush
@endsection


