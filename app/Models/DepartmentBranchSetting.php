<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class DepartmentBranchSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'branch_id',
        'department_id',
        'kpi_metrics',
        'late_threshold_minutes',
        'overtime_rate_multiplier',
    ];

    protected $casts = [
        'kpi_metrics' => 'json',
        'overtime_rate_multiplier' => 'decimal:2',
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
}
