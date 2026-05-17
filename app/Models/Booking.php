<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable as ScoutSearchable;
use App\Traits\Searchable as CustomSearchable;

use App\Models\Traits\HasBranchScope;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Booking extends Model
{
    use HasFactory, HasBranchScope, ScoutSearchable, CustomSearchable, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $searchable = ['id', 'status', 'payment_status', 'user.name', 'user.email'];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'booking_number' => $this->booking_number,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'hotel_id' => $this->hotel_id,
            'branch_id' => $this->branch_id,
            'user_name' => $this->user?->name,
            'user_email' => $this->user?->email,
        ];
    }

    protected $fillable = [
        'user_id',
        'hotel_id',
        'branch_id',
        'room_variant_id',
        'coupon_id',
        'check_in',
        'check_out',
        'total_amount',
        'discount_amount',
        'currency_code',
        'exchange_rate',
        'base_amount',
        'price_breakdown',   // Phase 1: frozen per-night price snapshot
        'price_frozen_at',   // Phase 1: timestamp of price lock
        'payment_status',
        'payment_intent_id', // Phase 1: idempotency key from gateway
        'payment_gateway',   // Phase 1: which gateway processed the payment
        'status',
        'booking_number',
        'special_requests',
        'whatsapp_phone',
        'country',
        'source',            // Phase 2: Booking.com, Airbnb, etc.
        'room_id',
        'version',
    ];

    protected $casts = [
        'price_breakdown' => 'array',
        'price_frozen_at' => 'datetime',
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'booking_id');
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function variant()
    {
        return $this->belongsTo(RoomVariant::class, 'room_variant_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function upsells()
    {
        return $this->belongsToMany(UpsellItem::class, 'booking_upsells')
                    ->withPivot(['quantity', 'price_at_booking'])
                    ->withTimestamps();
    }

    public function guestDocuments()
    {
        return $this->hasMany(GuestDocument::class);
    }

    public function folio()
    {
        return $this->hasOne(Folio::class);
    }

    /**
     * Determines if the guest is a VIP based on loyalty tier.
     */
    public function isVip(): bool
    {
        if (!$this->user) return false;
        return in_array($this->user->loyalty_tier, ['gold', 'platinum']);
    }
}
