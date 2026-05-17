<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id', 
        'room_variant_id', 
        'channel_id', 
        'external_room_id', 
        'external_rate_id', 
        'sync_active', 
        'last_sync_details', 
        'last_synced_at'
    ];

    protected $casts = [
        'last_sync_details' => 'array',
        'last_synced_at' => 'datetime',
        'sync_active' => 'boolean'
    ];

    public function variant()
    {
        return $this->belongsTo(RoomVariant::class, 'room_variant_id');
    }

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }
}
