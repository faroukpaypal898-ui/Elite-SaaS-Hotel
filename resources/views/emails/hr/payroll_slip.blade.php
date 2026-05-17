<x-mail::message>
# Payroll Slip Available

Hello {{ $payroll->employee->user->name ?? 'Employee' }},

Your payroll slip for the period **{{ $payroll->period_year }} - {{ str_pad($payroll->period_month, 2, '0', STR_PAD_LEFT) }}** has been processed and is now available for review.

<x-mail::panel>
**Base Salary:** {{ $payroll->salary_currency }} {{ number_format($payroll->base_salary, 2) }}  
**Gross Salary:** {{ $payroll->salary_currency }} {{ number_format($payroll->gross_salary, 2) }}  
**Total Deductions:** {{ $payroll->salary_currency }} {{ number_format($payroll->total_deductions, 2) }}  

### **Net Salary:** {{ $payroll->salary_currency }} {{ number_format($payroll->net_salary, 2) }}
</x-mail::panel>

If you have any questions regarding deductions, overtime, or allowances, please log in to your dashboard for a detailed breakdown or contact the HR department.

<x-mail::button :url="url('/employee/payroll')">
View Detailed Payroll Slip
</x-mail::button>

Thanks,<br>
Finance & HR Department, {{ config('app.name') }}
</x-mail::message>
