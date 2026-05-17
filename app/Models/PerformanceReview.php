<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_profile_id',
        'hotel_id',
        'reviewer_id',
        'period_label',
        'review_date',
        'punctuality_score',
        'productivity_score',
        'teamwork_score',
        'attitude_score',
        'overall_score',
        'strengths',
        'improvements',
        'goals_next_period',
        'is_shared_with_employee',
        'shared_at',
        'employee_acknowledged',
        'acknowledged_at',
    ];

    protected $casts = [
        'review_date' => 'date',
        'overall_score' => 'decimal:2',
        'is_shared_with_employee' => 'boolean',
        'shared_at' => 'datetime',
        'employee_acknowledged' => 'boolean',
        'acknowledged_at' => 'datetime',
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

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
