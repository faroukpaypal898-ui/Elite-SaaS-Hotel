<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class JobTitle extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'department_id',
        'name',
        'level',
        'responsibilities',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
