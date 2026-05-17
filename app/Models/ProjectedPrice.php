<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectedPrice extends Model
{
    protected $fillable = [
        'hotel_id',
        'room_variant_id',
        'date',
        'base_price',
        'projected_price',
        'rules_applied'
    ];

    protected $casts = [
        'date' => 'date',
        'rules_applied' => 'array',
        'base_price' => 'decimal:2',
        'projected_price' => 'decimal:2',
    ];

    public function roomVariant()
    {
        return $this->belongsTo(RoomVariant::class);
    }
}
