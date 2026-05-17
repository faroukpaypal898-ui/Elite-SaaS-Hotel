<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class ServiceRequest extends Model
{
    use HasBranchScope;

    protected $fillable = [
        'hotel_id', 'branch_id', 'type', 'title', 'description',
        'status', 'priority', 'requested_by', 'assigned_to',
        'room_id', 'booking_id', 'metadata', 'resolved_at',
        'estimated_cost', 'actual_cost', 'time_spent_minutes'
    ];

    protected $casts = [
        'metadata'    => 'array',
        'resolved_at' => 'datetime',
    ];

    // Type constants
    const TYPE_MAINTENANCE = 'maintenance';
    const TYPE_CLEANING    = 'cleaning';
    const TYPE_CONCIERGE   = 'concierge';
    const TYPE_SECURITY    = 'security';
    const TYPE_SPA         = 'spa';
    const TYPE_EVENT       = 'event';
    const TYPE_LAUNDRY     = 'laundry';
    const TYPE_LOST_FOUND  = 'lost_found';

    // Status constants
    const STATUS_OPEN        = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_RESOLVED    = 'resolved';
    const STATUS_CLOSED      = 'closed';

    // Priority constants
    const PRIORITY_LOW    = 'low';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_HIGH   = 'high';
    const PRIORITY_URGENT = 'urgent';

    // ─── Lifecycle Hooks ──────────────────────────────────────────────
    protected static function booted()
    {
        static::addGlobalScope(new HotelScope);

        static::created(function ($request) {
            if ($request->type === self::TYPE_MAINTENANCE && $request->room_id) {
                // If it's a high/urgent priority maintenance issue, take room out of order
                if (in_array($request->priority, [self::PRIORITY_HIGH, self::PRIORITY_URGENT])) {
                    $request->room->putOutOfOrder('Urgent Maintenance: ' . $request->title);
                } else {
                    $request->room->putUnderMaintenance();
                }
            }
        });

        static::updated(function ($request) {
            if ($request->type === self::TYPE_MAINTENANCE && $request->room_id && $request->isDirty('status')) {
                // When maintenance is resolved, the room needs to be cleaned/inspected
                if (in_array($request->status, [self::STATUS_RESOLVED, self::STATUS_CLOSED])) {
                    $request->room->markAsDirty();
                }
            }
        });
    }

    // ─── Scopes ───────────────────────────────────────────────
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForHotel($query, int $hotelId)
    {
        return $query->where('hotel_id', $hotelId);
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [self::STATUS_OPEN, self::STATUS_IN_PROGRESS]);
    }

    // ─── Relationships ─────────────────────────────────────────
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // ─── Helpers ───────────────────────────────────────────────
    public function statusBadgeColor(): string
    {
        return match($this->status) {
            'open'        => 'amber',
            'in_progress' => 'blue',
            'resolved'    => 'emerald',
            'closed'      => 'slate',
            default       => 'slate',
        };
    }

    public function priorityBadgeColor(): string
    {
        return match($this->priority) {
            'urgent' => 'rose',
            'high'   => 'orange',
            'normal' => 'blue',
            'low'    => 'slate',
            default  => 'slate',
        };
    }
}
