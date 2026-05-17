<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingUpsell extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'upsell_item_id',
        'quantity',
        'price_at_booking',
    ];

    protected $casts = [
        'price_at_booking' => 'decimal:2',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(UpsellItem::class, 'upsell_item_id');
    }
}
