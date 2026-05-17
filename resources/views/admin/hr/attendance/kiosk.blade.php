@extends('layouts.admin')

@section('title', 'Attendance Kiosk')
@section('page_title', 'Employee Kiosk')

@push('styles')
<style>
    .numpad-btn {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        font-size: 24px;
        font-weight: bold;
        transition: all 0.2s;
    }
    .numpad-btn:hover {
        background-color: var(--primary-color);
        color: white;
        transform: scale(1.05);
    }
    .numpad-btn:active {
        transform: scale(0.95);
    }
    .pin-dots {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 30px;
    }
    .pin-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: #e2e8f0;
        transition: all 0.2s;
    }
    .pin-dot.filled {
        background-color: var(--primary-color);
    }
</style>
@endpush

@section('content')
<div class="flex justify-center items-center h-full min-h-[70vh]">
    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl shadow-2xl w-full max-w-md text-center" x-data="kioskData()">
        
        <div class="mb-6">
            <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-2">Welcome!</h2>
            <p class="text-slate-500 dark:text-slate-400">Please enter your 4-digit PIN</p>
        </div>

        <!-- Mode Toggle (Check In / Check Out) -->
        <div class="flex justify-center gap-4 mb-8">
            <button @click="type = 'in'" :class="type === 'in' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'" class="px-6 py-2 rounded-xl font-bold transition">Check In</button>
            <button @click="type = 'out'" :class="type === 'out' ? 'bg-rose-500 text-white shadow-lg shadow-rose-500/30' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'" class="px-6 py-2 rounded-xl font-bold transition">Check Out</button>
        </div>

        <!-- PIN Display -->
        <div class="pin-dots">
            <div class="pin-dot" :class="pin.length >= 1 ? 'filled' : ''"></div>
            <div class="pin-dot" :class="pin.length >= 2 ? 'filled' : ''"></div>
            <div class="pin-dot" :class="pin.length >= 3 ? 'filled' : ''"></div>
            <div class="pin-dot" :class="pin.length >= 4 ? 'filled' : ''"></div>
        </div>

        <!-- Numpad -->
        <div class="grid grid-cols-3 gap-4 justify-items-center mb-6">
            <template x-for="i in 9">
                <button @click="addNumber(i)" class="numpad-btn bg-slate-50 dark:bg-slate-700 text-slate-800 dark:text-white shadow-sm" x-text="i"></button>
            </template>
            <button @click="clear()" class="numpad-btn bg-rose-50 dark:bg-rose-900/30 text-rose-500 dark:text-rose-400 text-sm shadow-sm">CLR</button>
            <button @click="addNumber(0)" class="numpad-btn bg-slate-50 dark:bg-slate-700 text-slate-800 dark:text-white shadow-sm">0</button>
            <button @click="submit()" class="numpad-btn bg-emerald-50 dark:bg-emerald-900/30 text-emerald-500 dark:text-emerald-400 text-sm shadow-sm" :disabled="loading" :class="{'opacity-50 cursor-not-allowed': loading}">
                <span x-show="!loading">OK</span>
                <i x-show="loading" class="fa-solid fa-spinner fa-spin"></i>
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function kioskData() {
        return {
            pin: '',
            type: 'in',
            loading: false,
            
            addNumber(num) {
                if (this.pin.length < 4) {
                    this.pin += num;
                }
            },
            
            clear() {
                this.pin = '';
            },
            
            submit() {
                if (this.pin.length !== 4) {
                    toastr.warning('Please enter a 4-digit PIN');
                    return;
                }
                
                this.loading = true;
                
                $.ajax({
                    url: '{{ route("admin.hr.attendance.kiosk.process") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        pin_code: this.pin,
                        type: this.type
                    },
                    success: (response) => {
                        this.loading = false;
                        if (response.success) {
                            toastr.success(response.message);
                            this.clear();
                        } else {
                            toastr.error(response.message);
                            this.clear();
                        }
                    },
                    error: (xhr) => {
                        this.loading = false;
                        toastr.error('An error occurred.');
                        this.clear();
                    }
                });
            }
        };
    }
</script>
@endpush
