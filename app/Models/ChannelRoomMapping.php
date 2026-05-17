<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\HotelScope;

class ChannelRoomMapping extends Model
{
    protected $fillable = [
        'hotel_id', 'room_id', 'channel_connection_id',
        'channel_room_id', 'channel_room_type_code', 'is_active',
    ];

    protected static function booted() { static::addGlobalScope(new HotelScope); }

    public function room()              { return $this->belongsTo(Room::class); }
    public function channelConnection() { return $this->belongsTo(ChannelConnection::class); }
}
