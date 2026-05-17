<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\HotelScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WebhookToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'token',
        'source',
        'is_active',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new HotelScope);
    }
    
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
