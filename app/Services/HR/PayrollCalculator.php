<?php

namespace App\Services\HR;

use App\Models\PayrollRecord;
use App\Models\EmployeeProfile;
use App\Models\AttendanceLog;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollCalculator
{
    /**
     * Generate payroll for an employee for a specific month/year.
     *
     * FIX v2 — Corrections applied:
     *   1. daily_rate now uses actual work days from the employee's shift, not hardcoded 30.
     *   2. Leave days are separated into paid / unpaid based on the LeaveRequest record.
     *   3. Work day counting respects the employee's shift days_of_week, not isWeekend().
     */
    public function calculate(EmployeeProfile $employee, int $month, int $year): array
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        // --- 1. Determine scheduled work days from the employee's active shift ---
        // Using a direct join to avoid the orWherePivot() limitation in some contexts
        $activeShift = $employee->shifts()
            ->wherePivot('effective_from', '<=', $startDate->toDateString())
            ->latest('employee_shifts.effective_from')
            ->get()
            ->first(function ($shift) use ($endDate) {
                $effectiveTo = $shift->pivot->effective_to;
                return is_null($effectiveTo) || $effectiveTo >= $endDate->toDateString();
            });

        // If the employee has an active shift, use its days_of_week; otherwise default to Mon–Fri (1-5)
        $workDays = $activeShift
            ? (is_string($activeShift->days_of_week)
                ? json_decode($activeShift->days_of_week, true)
                : $activeShift->days_of_week)
            : [1, 2, 3, 4, 5];

        // Count calendar days in the month that fall on scheduled work days
        $totalWorkDays = 0;
        $current = $startDate->copy();
        while ($current->lte($endDate)) {
            if (in_array($current->dayOfWeekIso, $workDays)) {
                $totalWorkDays++;
            }
            $current->addDay();
        }
        $totalWorkDays = max($totalWorkDays, 1); // Prevent division by zero

        // --- 2. Fetch attendance logs for the period ---
        $logs = AttendanceLog::where('employee_profile_id', $employee->id)
            ->whereBetween('attendance_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        // --- 3. Fetch approved leave requests for the period ---
        $approvedLeaves = LeaveRequest::where('employee_profile_id', $employee->id)
            ->where('status', 'approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('from_date', [$startDate, $endDate])
                  ->orWhereBetween('to_date', [$startDate, $endDate]);
            })
            ->get();

        $leaveDaysPaid   = 0;
        $leaveDaysUnpaid = 0;
        foreach ($approvedLeaves as $leave) {
            // affects_payroll true usually means it deducts from salary (unpaid leave)
            if (isset($leave->affects_payroll) && $leave->affects_payroll) {
                $leaveDaysUnpaid += (int) ceil($leave->total_days);
            } else {
                $leaveDaysPaid += (int) ceil($leave->total_days);
            }
        }

        $stats = [
            'total_work_days'       => $totalWorkDays,
            'present_days'          => $logs->whereIn('status', ['present', 'late'])->count(),
            'absent_days'           => $logs->where('status', 'absent')->count(),
            'late_minutes_total'    => (int) $logs->sum('late_minutes'),
            'overtime_minutes_total'=> (int) $logs->sum('overtime_minutes'),
            'leave_days_paid'       => $leaveDaysPaid,
            'leave_days_unpaid'     => $leaveDaysUnpaid,
        ];

        // --- 4. Financial Calculations ---
        $baseSalary  = (float) $employee->base_salary;

        // FIX: Use actual scheduled work days, not hardcoded 30
        $dailyRate   = $baseSalary / $totalWorkDays;
        $hourlyRate  = $dailyRate / 8;          // 8-hour standard workday
        $minuteRate  = $hourlyRate / 60;

        // Deductions
        $deductionAbsence = $stats['absent_days'] * $dailyRate;
        $deductionUnpaidLeave = $stats['leave_days_unpaid'] * $dailyRate;
        $deductionLate    = $stats['late_minutes_total'] * $minuteRate;

        // Overtime at 1.5× rate
        $overtimeAmount = $stats['overtime_minutes_total'] * $minuteRate * 1.5;

        // Allowances from employee profile
        $allowances = [];
        if (($ta = (float) ($employee->transport_allowance ?? 0)) > 0) {
            $allowances[] = ['name' => 'Transport Allowance', 'amount' => $ta];
        }
        if (($ha = (float) ($employee->housing_allowance ?? 0)) > 0) {
            $allowances[] = ['name' => 'Housing Allowance', 'amount' => $ha];
        }
        $totalAllowances = collect($allowances)->sum('amount');

        $grossSalary     = $baseSalary + $totalAllowances + $overtimeAmount;
        $totalDeductions = $deductionAbsence + $deductionLate + $deductionUnpaidLeave;
        $netSalary       = max(0, $grossSalary - $totalDeductions); // Net salary cannot be negative

        return [
            'employee_profile_id'    => $employee->id,
            'hotel_id'               => $employee->hotel_id,
            'branch_id'              => $employee->branch_id,
            'period_month'           => $month,
            'period_year'            => $year,
            'total_work_days'        => $stats['total_work_days'],
            'present_days'           => $stats['present_days'],
            'absent_days'            => $stats['absent_days'],
            'late_minutes_total'     => $stats['late_minutes_total'],
            'overtime_minutes_total' => $stats['overtime_minutes_total'],
            'leave_days_paid'        => $stats['leave_days_paid'],
            'leave_days_unpaid'      => $stats['leave_days_unpaid'],
            'base_salary'            => $baseSalary,
            'salary_currency'        => $employee->salary_currency ?? 'USD',
            'allowances'             => $allowances,
            'overtime_amount'        => round($overtimeAmount, 2),
            'deduction_absence'      => round($deductionAbsence, 2),
            'deduction_late'         => round($deductionLate, 2),
            'deductions_other'       => $deductionUnpaidLeave > 0
                                            ? [['name' => 'Unpaid Leave', 'amount' => round($deductionUnpaidLeave, 2)]]
                                            : [],
            'gross_salary'           => round($grossSalary, 2),
            'total_deductions'       => round($totalDeductions, 2),
            'net_salary'             => round($netSalary, 2),
            'status'                 => 'draft',
        ];
    }

    /**
     * Store or update a payroll record.
     * Uses updateOrCreate to prevent duplicate payrolls for the same period.
     */
    public function save(array $data): PayrollRecord
    {
        return PayrollRecord::updateOrCreate(
            [
                'employee_profile_id' => $data['employee_profile_id'],
                'period_month'        => $data['period_month'],
                'period_year'         => $data['period_year'],
            ],
            $data
        );
    }
}
