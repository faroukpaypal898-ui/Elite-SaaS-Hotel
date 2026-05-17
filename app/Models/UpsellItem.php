<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpsellItem extends Model
{
    use HasFactory, \App\Traits\Searchable;

    protected $searchable = ['name', 'description'];
    protected $fillable = [
        'hotel_id',
        'name',
        'description',
        'price',
        'icon',
        'image',
        'category',
        'pricing_type',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
