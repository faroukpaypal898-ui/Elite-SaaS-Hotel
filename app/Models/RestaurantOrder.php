<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class RestaurantOrder extends Model
{
    protected $fillable = [
        'restaurant_id', 'hotel_id', 'user_id', 'booking_id', 
        'table_number', 'type', 'status', 'total_amount', 'payment_status'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function items()
    {
        return $this->hasMany(RestaurantOrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
