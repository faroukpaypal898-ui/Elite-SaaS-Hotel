<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelChannelSetting extends Model
{
    use HasFactory;

    protected $fillable = ['hotel_id', 'channel_id', 'channel_hotel_id', 'credentials', 'is_connected'];

    protected $casts = [
        'credentials' => 'array',
        'is_connected' => 'boolean'
    ];
}
