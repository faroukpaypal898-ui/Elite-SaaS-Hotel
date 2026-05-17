<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * RoomStatusLog — Audit trail for room state machine transitions.
 *
 * @see \App\Services\RoomStateService
 * @see \App\Models\Enums\RoomStatus
 */
class RoomStatusLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'hotel_id',
        'room_id',
        'from_status',
        'to_status',
        'changed_by',
        'reason',
        'booking_id',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
