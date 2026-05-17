<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\HotelScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GuestSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'booking_id',
        'token',
        'expires_at',
        'last_activity_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_activity_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new HotelScope);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function messages()
    {
        return $this->hasMany(GuestMessage::class);
    }

    public function isValid(): bool
    {
        return $this->expires_at->isFuture();
    }
}
