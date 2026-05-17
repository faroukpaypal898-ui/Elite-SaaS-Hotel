<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class EmployeeProfile extends Model
{
    use HasFactory, HasBranchScope;

    protected $fillable = [
        'user_id',
        'hotel_id',
        'branch_id',
        'department_id',
        'national_id',
        'job_title',
        'employment_type',
        'hire_date',
        'probation_end_date',
        'contract_end_date',
        'base_salary',
        'salary_currency',
        'salary_cycle',
        'bank_account_details',
        'emergency_contact_name',
        'emergency_contact_phone',
        'profile_photo',
        'bio',
        'annual_leave_balance',
        'sick_leave_balance',
        'employee_code',
        'pin_code',
        'qr_token',
        'is_active',
    ];

    protected $casts = [
        'national_id' => 'encrypted',
        'bank_account_details' => 'encrypted:json',
        'hire_date' => 'date',
        'probation_end_date' => 'date',
        'contract_end_date' => 'date',
        'base_salary' => 'decimal:2',
        'is_active' => 'boolean',
        'pin_code' => 'hashed',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'employee_shifts')
            ->withPivot(['effective_from', 'effective_to', 'is_override', 'override_reason'])
            ->withTimestamps();
    }

    public function employeeShifts()
    {
        return $this->hasMany(EmployeeShift::class);
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function payrollRecords()
    {
        return $this->hasMany(PayrollRecord::class);
    }

    public function performanceReviews()
    {
        return $this->hasMany(PerformanceReview::class);
    }
}
