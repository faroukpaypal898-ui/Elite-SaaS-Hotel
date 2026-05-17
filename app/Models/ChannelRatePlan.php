<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\HotelScope;

class ChannelRatePlan extends Model
{
    protected $fillable = [
        'hotel_id', 'channel_connection_id', 'room_id',
        'rate_plan_id', 'rate_plan_name', 'markup_percentage', 'is_active',
    ];

    protected static function booted() { static::addGlobalScope(new HotelScope); }

    public function room()              { return $this->belongsTo(Room::class); }
    public function channelConnection() { return $this->belongsTo(ChannelConnection::class); }
}
