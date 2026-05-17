<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class PayrollRecord extends Model
{
    use HasFactory, HasBranchScope;

    protected $fillable = [
        'employee_profile_id',
        'hotel_id',
        'branch_id',
        'payroll_period_id',
        'period_month',
        'period_year',
        'total_work_days',
        'present_days',
        'absent_days',
        'late_minutes_total',
        'overtime_minutes_total',
        'leave_days_paid',
        'leave_days_unpaid',
        'base_salary',
        'salary_currency',
        'allowances',
        'overtime_amount',
        'deduction_absence',
        'deduction_late',
        'deductions_other',
        'gross_salary',
        'total_deductions',
        'net_salary',
        'journal_entry_id',
        'status',
        'approved_by',
        'approved_at',
        'payment_date',
        'payment_method',
        'payment_reference',
        'notes',
    ];

    protected $casts = [
        'allowances' => 'json',
        'deductions_other' => 'json',
        'base_salary' => 'integer',
        'overtime_amount' => 'integer',
        'deduction_absence' => 'integer',
        'deduction_late' => 'integer',
        'gross_salary' => 'integer',
        'total_deductions' => 'integer',
        'net_salary' => 'integer',
        'approved_at' => 'datetime',
        'payment_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function employee()
    {
        return $this->belongsTo(EmployeeProfile::class, 'employee_profile_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Rule 5: Payroll must have a journal entry before marking as paid.
     */
    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    /**
     * Rule 5 enforcement: cannot mark as paid without journal entry.
     */
    public function canMarkAsPaid(): bool
    {
        return $this->journal_entry_id !== null;
    }
}
