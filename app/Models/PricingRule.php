<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    use HasFactory, \App\Traits\Searchable;

    protected $searchable = ['name', 'rule_type'];
    protected $fillable = [
        'hotel_id',
        'name',
        'type',
        'adjustment_type',
        'adjustment_value',
        'start_date',
        'end_date',
        'priority',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'adjustment_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
