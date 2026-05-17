<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\HotelScope;

class Webhook extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'source',
        'event_type',
        'payload',
        'reference_id',
        'status',
        'retries',
        'error_message',
        'processed_at',
        'processing_time_ms',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }
}
