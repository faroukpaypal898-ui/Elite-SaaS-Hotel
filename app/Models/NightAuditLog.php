<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class NightAuditLog extends Model
{
    protected $fillable = [
        'hotel_id', 'audit_date', 'status', 'run_by', 
        'started_at', 'completed_at', 'summary_json'
    ];

    protected $casts = [
        'audit_date' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'summary_json' => 'array',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function runBy()
    {
        return $this->belongsTo(User::class, 'run_by');
    }
}
