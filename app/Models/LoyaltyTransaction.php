<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class LoyaltyTransaction extends Model
{
    protected $table = 'loyalty_history';

    protected $fillable = [
        'user_id',
        'hotel_id',
        'booking_id',
        'points',
        'type',
        'description',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
