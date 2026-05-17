<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class DepartmentTask extends Model
{
    use HasFactory, HasBranchScope;

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    protected $fillable = [
        'hotel_id', 'branch_id', 'department_id',
        'assigned_by', 'assigned_to',
        'title', 'description', 'priority', 'status',
        'due_at', 'completed_at', 'metadata'
    ];

    protected $casts = [
        'metadata' => 'json',
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function hotel() {
        return $this->belongsTo(Hotel::class);
    }

    public function branch() {
        return $this->belongsTo(Branch::class);
    }

    public function department() {
        return $this->belongsTo(Department::class);
    }

    public function assigner() {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function assignee() {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
