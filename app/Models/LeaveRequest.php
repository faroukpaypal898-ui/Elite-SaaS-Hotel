<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_profile_id',
        'hotel_id',
        'type',
        'from_date',
        'to_date',
        'total_days',
        'reason',
        'status',
        'dept_manager_id',
        'dept_approved_at',
        'dept_notes',
        'hr_manager_id',
        'hr_approved_at',
        'hr_notes',
        'admin_id',
        'admin_approved_at',
        'admin_notes',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'affects_payroll',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'total_days' => 'decimal:2',
        'dept_approved_at' => 'datetime',
        'hr_approved_at' => 'datetime',
        'admin_approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'affects_payroll' => 'boolean',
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

    public function deptManager()
    {
        return $this->belongsTo(User::class, 'dept_manager_id');
    }

    public function hrManager()
    {
        return $this->belongsTo(User::class, 'hr_manager_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function rejector()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
