<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Traits\HasBranchScope;

class RoomVariant extends Model
{
    use HasFactory, HasBranchScope;

    protected $fillable = ['room_id', 'hotel_id', 'branch_id', 'name', 'price', 'total_inventory', 'capacity_adults', 'capacity_children', 'status'];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
