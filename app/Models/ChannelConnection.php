<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Scopes\HotelScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChannelConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id', 'channel', 'api_key', 'credentials', 'status',
        'last_sync_at', 'circuit_failures', 'circuit_opened_at',
    ];

    protected $casts = [
        'api_key'           => 'encrypted',
        'credentials'       => 'encrypted:array',
        'last_sync_at'      => 'datetime',
        'circuit_opened_at' => 'datetime',
    ];

    // Circuit Breaker thresholds
    const CIRCUIT_FAILURE_THRESHOLD = 5;
    const CIRCUIT_RESET_TIMEOUT     = 300; // seconds (5 min)

    protected static function booted()
    {
        static::addGlobalScope(new HotelScope);
    }

    public function hotel()         { return $this->belongsTo(Hotel::class); }
    public function roomMappings()  { return $this->hasMany(ChannelRoomMapping::class); }
    public function ratePlans()     { return $this->hasMany(ChannelRatePlan::class); }

    // --- Circuit Breaker Logic ---

    public function isCircuitOpen(): bool
    {
        if ($this->circuit_failures < self::CIRCUIT_FAILURE_THRESHOLD) {
            return false; // Closed (normal)
        }
        // Half-open: timeout elapsed, allow a probe
        if ($this->circuit_opened_at && now()->diffInSeconds($this->circuit_opened_at) > self::CIRCUIT_RESET_TIMEOUT) {
            return false;
        }
        return true; // Open — stop requests
    }

    public function recordSuccess(): void
    {
        $this->update(['circuit_failures' => 0, 'circuit_opened_at' => null, 'status' => 'active']);
    }

    public function recordFailure(): void
    {
        $failures = $this->circuit_failures + 1;
        $this->update([
            'circuit_failures'  => $failures,
            'circuit_opened_at' => $failures >= self::CIRCUIT_FAILURE_THRESHOLD ? now() : $this->circuit_opened_at,
            'status'            => $failures >= self::CIRCUIT_FAILURE_THRESHOLD ? 'error' : $this->status,
        ]);
    }
}
