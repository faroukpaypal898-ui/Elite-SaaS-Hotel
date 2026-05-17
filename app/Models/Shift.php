<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class Shift extends Model
{
    use HasFactory, HasBranchScope;

    protected $fillable = [
        'hotel_id',
        'branch_id',
        'department_id',
        'name',
        'color',
        'start_time',
        'end_time',
        'break_duration_minutes',
        'days_of_week',
        'is_overnight',
        'is_active',
    ];

    protected $casts = [
        'days_of_week' => 'json',
        'is_overnight' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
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

    public function employees()
    {
        return $this->belongsToMany(EmployeeProfile::class, 'employee_shifts')
            ->withPivot(['effective_from', 'effective_to', 'is_override', 'override_reason'])
            ->withTimestamps();
    }
}
