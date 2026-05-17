<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory, \App\Traits\Searchable;

    protected $searchable = ['name', 'location', 'phone', 'email'];

    protected $fillable = [
        'hotel_id',
        'name',
        'slug',
        'city',
        'address',
        'phone',
        'email',
        'is_active',
        // Guest site fields (Phase 0.3)
        'subdomain',
        'theme_name',
        'cover_image',
        'description',
        'latitude',
        'longitude',
        'timezone',
        'currency',
        'primary_color',
        'contact_info',
        'settings',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'contact_info' => 'array',
        'settings'     => 'array',
        'latitude'     => 'decimal:7',
        'longitude'    => 'decimal:7',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);

        // Auto-generate slug from name on creation
        static::creating(function (Branch $branch) {
            if (empty($branch->slug)) {
                $branch->slug = \Illuminate\Support\Str::slug($branch->name);
            }
        });
    }

    // ── Relationships ──────────────────────────────────────────────

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function employees()
    {
        return $this->hasMany(EmployeeProfile::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    // ── Helpers ────────────────────────────────────────────────────

    /** Effective theme: branch override or hotel default */
    public function effectiveTheme(): string
    {
        return $this->theme_name ?? $this->hotel?->theme_name ?? 'luxury';
    }

    /** Effective primary color: branch override or hotel default */
    public function effectivePrimaryColor(): string
    {
        return $this->primary_color ?? $this->hotel?->primary_color ?? '#C9A961';
    }

    /** Effective currency: branch override or hotel default */
    public function effectiveCurrency(): string
    {
        return $this->currency ?? $this->hotel?->currency ?? 'USD';
    }

    /** Public URL prefix for this branch */
    public function siteUrl(): string
    {
        $hotelSubdomain = $this->hotel?->subdomain ?? 'hotel';
        $appDomain      = config('app.domain', 'localhost');

        return "https://{$hotelSubdomain}.{$appDomain}/b/{$this->slug}";
    }
}
