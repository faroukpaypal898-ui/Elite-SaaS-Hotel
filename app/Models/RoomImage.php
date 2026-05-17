<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomImage extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'image_path', 'sort_order', 'alt_text'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
