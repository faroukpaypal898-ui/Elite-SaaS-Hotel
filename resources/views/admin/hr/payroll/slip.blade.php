<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('hr.salary_slip') }} - {{ $payroll->employee->user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @media print {
            body { background: white !important; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e2e8f0 !important; }
            .print-bg-slate-50 { background-color: #f8fafc !important; }
        }
    </style>
</head>
<body class="bg-slate-100 py-10 min-h-screen text-slate-800">
    <div class="max-w-4xl mx-auto bg-white p-12 shadow-2xl rounded-xl print-border border border-slate-200">
        
        <!-- Action Buttons (No Print) -->
        <div class="mb-8 flex justify-end gap-3 no-print">
            <button onclick="window.close()" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-lg hover:bg-slate-50 font-semibold text-sm transition">{{ __('common.close') }}</button>
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold text-sm transition shadow flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                {{ __('hr.print_slip') }}
            </button>
        </div>

        <!-- Header -->
        <div class="border-b-2 border-slate-100 pb-8 mb-8 text-center relative">
            @if($payroll->status === 'approved')
                <div class="absolute right-0 top-0 border-4 border-emerald-500 text-emerald-500 font-black text-xl uppercase tracking-widest px-4 py-2 rotate-12 opacity-80 rounded-lg">{{ __('common.approved') }}</div>
            @endif
            <h1 class="text-3xl font-black text-indigo-900 tracking-[0.2em] uppercase mb-2">{{ __('hr.salary_slip') }}</h1>
            <h2 class="text-xl font-bold text-slate-700">{{ $payroll->hotel->name }}</h2>
            <p class="text-slate-500">{{ $payroll->branch->name }}</p>
            <div class="mt-4 inline-block bg-indigo-50 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-bold tracking-widest uppercase border border-indigo-100">
                {{ __('common.period') }}: {{ date('F Y', mktime(0, 0, 0, $payroll->period_month, 1, $payroll->period_year)) }}
            </div>
        </div>

        <!-- Info Grid -->
        <div class="grid grid-cols-2 gap-8 mb-10">
            <div class="space-y-3 p-5 rounded-xl print-bg-slate-50 bg-slate-50/50 border border-slate-100">
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.employee_name') }}</span>
                    <span class="font-bold text-slate-800">{{ $payroll->employee->user->name }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.employee_id') }}</span>
                    <span class="font-bold text-slate-800">{{ $payroll->employee->employee_code }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('common.department') }}</span>
                    <span class="font-bold text-slate-800">{{ $payroll->employee->department->name }}</span>
                </div>
                <div class="flex justify-between pb-1">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.designation') }}</span>
                    <span class="font-bold text-slate-800">{{ $payroll->employee->job_title }}</span>
                </div>
            </div>
            
            <div class="space-y-3 p-5 rounded-xl print-bg-slate-50 bg-slate-50/50 border border-slate-100">
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.slip_date') }}</span>
                    <span class="font-bold text-slate-800">{{ now()->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.pay_period') }}</span>
                    <span class="font-bold text-slate-800">{{ str_pad($payroll->period_month, 2, '0', STR_PAD_LEFT) }}/{{ $payroll->period_year }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.present_days') }}</span>
                    <span class="font-bold text-slate-800">{{ $payroll->present_days }} / {{ $payroll->total_work_days }}</span>
                </div>
                <div class="flex justify-between pb-1">
                    <span class="font-bold text-slate-500 text-xs uppercase tracking-wider">{{ __('hr.bank_account') }}</span>
                    <span class="font-mono text-xs font-bold text-slate-800">{{ $payroll->employee->bank_account_details['iban'] ?? __('common.na') ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- Salary Breakdown -->
        <div class="border border-slate-200 rounded-xl overflow-hidden mb-8">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 border-b border-slate-200">
                    <tr>
                        <th class="p-4 font-black uppercase tracking-widest text-slate-600 text-xs w-1/4 border-r border-slate-200">{{ __('hr.earnings') }}</th>
                        <th class="p-4 font-black uppercase tracking-widest text-slate-600 text-xs w-1/4 text-right border-r border-slate-200">{{ __('hr.amount') }}</th>
                        <th class="p-4 font-black uppercase tracking-widest text-slate-600 text-xs w-1/4 border-r border-slate-200">{{ __('hr.deductions') }}</th>
                        <th class="p-4 font-black uppercase tracking-widest text-slate-600 text-xs w-1/4 text-right">{{ __('hr.amount') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="p-4 font-semibold text-slate-800 border-r border-slate-100">{{ __('hr.basic_salary') }}</td>
                        <td class="p-4 font-mono text-emerald-600 text-right border-r border-slate-200">{{ number_format($payroll->base_salary, 2) }}</td>
                        <td class="p-4 font-semibold text-slate-800 border-r border-slate-100">{{ __('hr.absence') }} ({{ $payroll->absent_days }} {{ __('hr.days') }})</td>
                        <td class="p-4 font-mono text-rose-600 text-right">{{ number_format($payroll->deduction_absence, 2) }}</td>
                    </tr>
                    @php 
                        $maxRows = max(count($payroll->allowances) + ($payroll->overtime_amount > 0 ? 1 : 0), 2);
                    @endphp
                    @for($i = 0; $i < $maxRows; $i++)
                        <tr>
                            @php $allowance = $payroll->allowances[$i] ?? null; @endphp
                            
                            @if($i == 0 && $payroll->overtime_amount > 0)
                                <td class="p-4 font-semibold text-slate-800 border-r border-slate-100">{{ __('hr.overtime_pay') }}</td>
                                <td class="p-4 font-mono text-emerald-600 text-right border-r border-slate-200">{{ number_format($payroll->overtime_amount, 2) }}</td>
                            @elseif($allowance)
                                <td class="p-4 font-semibold text-slate-800 border-r border-slate-100">{{ $allowance['name'] }}</td>
                                <td class="p-4 font-mono text-emerald-600 text-right border-r border-slate-200">{{ number_format($allowance['amount'], 2) }}</td>
                            @else
                                <td class="p-4 border-r border-slate-100"></td><td class="p-4 border-r border-slate-200"></td>
                            @endif

                            @if($i == 0)
                                <td class="p-4 font-semibold text-slate-800 border-r border-slate-100">{{ __('hr.lateness') }} ({{ $payroll->late_minutes_total }} {{ __('hr.mins') }})</td>
                                <td class="p-4 font-mono text-rose-600 text-right">{{ number_format($payroll->deduction_late, 2) }}</td>
                            @else
                                <td class="p-4 border-r border-slate-100"></td><td class="p-4"></td>
                            @endif
                        </tr>
                    @endfor
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-200">
                    <tr>
                        <td class="p-4 font-black uppercase tracking-widest text-slate-700 text-xs border-r border-slate-200">{{ __('hr.gross_earnings') }}</td>
                        <td class="p-4 font-mono font-bold text-emerald-700 text-right border-r border-slate-200">{{ number_format($payroll->gross_salary, 2) }}</td>
                        <td class="p-4 font-black uppercase tracking-widest text-slate-700 text-xs border-r border-slate-200">{{ __('hr.total_deductions') }}</td>
                        <td class="p-4 font-mono font-bold text-rose-700 text-right">{{ number_format($payroll->total_deductions, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Net Payable Summary -->
        <div class="flex justify-end mb-12">
            <div class="bg-indigo-50 border-2 border-indigo-100 p-6 rounded-2xl w-80 text-right relative overflow-hidden">
                <div class="absolute -left-4 -top-4 text-indigo-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="relative z-10">
                    <p class="text-xs font-black uppercase tracking-widest text-indigo-400 mb-1">{{ __('hr.net_salary_payable') }}</p>
                    <div class="text-3xl font-black text-indigo-700 font-mono tracking-tighter">{{ $payroll->salary_currency }} {{ number_format($payroll->net_salary, 2) }}</div>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="border-t border-slate-200 pt-6 text-center text-xs text-slate-400">
            <p class="font-semibold mb-1">{{ __('hr.computer_generated_slip') }}</p>
            <p>&copy; {{ date('Y') }} {{ $payroll->hotel->name }}. {{ __('hr.all_rights_reserved') }}</p>
        </div>

    </div>
</body>
</html>
