<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'is_active',
        'credentials',
        'environment',
        'hotel_id'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'credentials' => 'encrypted:array', // Natively encrypts the JSON array before hitting SQLite
    ];
}
