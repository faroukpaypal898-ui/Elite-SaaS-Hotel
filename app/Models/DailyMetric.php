<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\HotelScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DailyMetric extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'date',
        'total_revenue',
        'rooms_sold',
        'available_rooms',
        'revpar',
        'adr',
        'occupancy_rate',
        'restaurant_revenue',
    ];

    protected $casts = [
        'date' => 'date',
        'total_revenue' => 'decimal:2',
        'revpar' => 'decimal:2',
        'adr' => 'decimal:2',
        'occupancy_rate' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new HotelScope);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
