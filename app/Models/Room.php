<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable as ScoutSearchable;
use App\Traits\Searchable as CustomSearchable;

use App\Models\Traits\HasBranchScope;

class Room extends Model
{
    use HasFactory, HasBranchScope, ScoutSearchable, CustomSearchable;

    protected $searchable = ['name', 'description'];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'pms_status' => $this->pms_status,
            'hotel_id' => $this->hotel_id,
            'branch_id' => $this->branch_id,
        ];
    }

    protected $fillable = [
        'name', 'slug', 'description', 'short_description', 'main_image', 
        'status', 'hotel_id', 'branch_id', 'cleaning_status', 'operational_status', 
        'pms_status', 'cleaning_priority', 'hk_notes'
    ];

    protected $casts = [
        'pms_status' => \App\Models\Enums\RoomStatus::class,
    ];
    
    // Operational Status Constants
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_DIRTY = 'dirty';
    public const STATUS_OUT_OF_ORDER = 'out_of_order';
    public const STATUS_MAINTENANCE = 'maintenance';

    // ─── State Transition Methods ───────────────────────────────────────────────

    /**
     * Set the room's PMS status using the transition service.
     */
    public function setPmsStatus(\App\Models\Enums\RoomStatus $status, ?string $reason = null): void
    {
        app(\App\Services\RoomStateService::class)->transition($this, $status, $reason);
    }

    public function markAsDirty(): void
    {
        $this->update([
            'operational_status' => self::STATUS_DIRTY,
            'pms_status' => \App\Models\Enums\RoomStatus::VACANT_DIRTY->value
        ]);
    }

    public function markAsClean(): void
    {
        // Check for active maintenance tickets
        $hasActiveMaintenance = ServiceRequest::where('room_id', $this->id)
            ->where('type', ServiceRequest::TYPE_MAINTENANCE)
            ->open()
            ->exists();

        $status = $hasActiveMaintenance ? self::STATUS_MAINTENANCE : self::STATUS_AVAILABLE;
        $pmsStatus = $hasActiveMaintenance ? \App\Models\Enums\RoomStatus::MAINTENANCE : \App\Models\Enums\RoomStatus::VACANT_CLEAN;

        $this->update([
            'operational_status' => $status,
            'cleaning_status' => 'clean',
            'pms_status' => $pmsStatus->value
        ]);
    }

    public function putUnderMaintenance(): void
    {
        $this->update([
            'operational_status' => self::STATUS_MAINTENANCE,
            'pms_status' => \App\Models\Enums\RoomStatus::MAINTENANCE->value
        ]);
    }

    public function putOutOfOrder(string $reason = null): void
    {
        $this->update([
            'operational_status' => self::STATUS_OUT_OF_ORDER,
            'pms_status' => \App\Models\Enums\RoomStatus::OUT_OF_ORDER->value,
            'hk_notes' => $reason
        ]);
    }

    
    public function getRouteKeyName()
    {
        return 'slug';
    }


    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function variants()
    {
        return $this->hasMany(RoomVariant::class);
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'room_amenity');
    }

    public function channelMappings()
    {
        return $this->hasMany(ChannelRoomMapping::class);
    }
}
