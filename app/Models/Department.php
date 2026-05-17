<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class Department extends Model
{
    use HasFactory, HasBranchScope;

    protected $fillable = [
        'hotel_id',
        'branch_id',
        'name',
        'slug',
        'color',
        'icon',
        'description',
        'is_active',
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

    public function employees()
    {
        return $this->hasMany(EmployeeProfile::class);
    }
}
