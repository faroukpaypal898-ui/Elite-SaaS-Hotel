<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use \App\Traits\Searchable;

    protected $searchable = ['action', 'ip_address', 'user.name'];
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'hotel_id',
        'action',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
        
        static::deleting(function ($log) {
            throw new \Exception("Audit logs are immutable and cannot be deleted.");
        });

        static::updating(function ($log) {
            throw new \Exception("Audit logs are immutable and cannot be updated.");
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    public static function log(string $action, $subject = null, array $properties = [], ?int $hotelId = null): self
    {
        return static::create([
            'user_id'      => auth()->id(),
            'hotel_id'     => $hotelId ?? session('hotel_id') ?? auth()->user()?->hotel_id,
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'properties'   => $properties,
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
        ]);
    }
}
