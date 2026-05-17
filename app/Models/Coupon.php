<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\HotelScope;

class Coupon extends Model
{
    use HasFactory, \App\Traits\Searchable;

    protected $searchable = ['code', 'description'];

    protected $fillable = [
        'hotel_id',
        'code',
        'type',
        'value',
        'min_purchase',
        'expires_at',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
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

    public function isValidFor($amount)
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($amount < $this->min_purchase) return false;
        
        return true;
    }

    public function calculateDiscount($amount)
    {
        if ($this->type === 'percentage') {
            return ($amount * $this->value) / 100;
        }
        
        return min($this->value, $amount);
    }
}
