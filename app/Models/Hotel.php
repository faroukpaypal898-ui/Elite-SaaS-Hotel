<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Hotel extends Model
{
    use HasFactory, Notifiable, HasRoles, \App\Traits\Searchable;

    protected $searchable = ['name', 'email', 'phone'];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'address',
        'city',
        'country',
        'phone',
        'email',
        'timezone',
        'currency',
        'primary_color',
        'is_active',
        'subdomain',
        'theme_name',
        'subscription_plan',
        'subscription_plan_id',
        'subscription_status',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hotel) {
            if (empty($hotel->slug)) {
                $hotel->slug = Str::slug($hotel->name);
            }
            if (empty($hotel->subdomain)) {
                $hotel->subdomain = explode('-', $hotel->slug)[0];
            }
            $hotel->subdomain = strtolower($hotel->subdomain);
        });

        static::created(function ($hotel) {
            $gateways = [
                ['name' => 'paypal', 'display_name' => 'PayPal', 'is_active' => false, 'credentials' => []],
                ['name' => 'stripe', 'display_name' => 'Stripe', 'is_active' => false, 'credentials' => []],
                ['name' => 'visa', 'display_name' => 'Visa', 'is_active' => true, 'credentials' => []],
                ['name' => 'mastercard', 'display_name' => 'Mastercard', 'is_active' => true, 'credentials' => []],
                ['name' => 'amex', 'display_name' => 'American Express', 'is_active' => true, 'credentials' => []],
            ];
            
            foreach ($gateways as $gw) {
                \App\Models\PaymentGateway::withoutGlobalScope('tenant')->create([
                    'hotel_id' => $hotel->id,
                    'name' => $gw['name'],
                    'display_name' => $gw['display_name'],
                    'is_active' => $gw['is_active'],
                    'credentials' => $gw['credentials'],
                ]);
            }

            // Seed default settings from hotel_id = 1 or a template
            $templateSettings = \App\Models\Setting::withoutGlobalScope('tenant')->where('hotel_id', 1)->get();
            if ($templateSettings->isEmpty()) {
                // Fallback or handle case where no settings exist at all
            } else {
                foreach ($templateSettings as $setting) {
                    \App\Models\Setting::withoutGlobalScope('tenant')->create([
                        'hotel_id' => $hotel->id,
                        'key' => $setting->key,
                        'value' => $setting->value,
                        'display_name' => $setting->display_name,
                        'group' => $setting->group,
                        'type' => $setting->type,
                    ]);
                }
            }
        });
    }

    // Relationships
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function customPricingRules()
    {
        return $this->hasMany(CustomPricingRule::class);
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function staff()
    {
        return $this->hasMany(User::class);
    }

    public function settings()
    {
        return $this->hasMany(Setting::class);
    }

    public function paymentGateways()
    {
        return $this->hasMany(PaymentGateway::class);
    }

    // Revenue helpers
    public function revenueToday()
    {
        return $this->bookings()
            ->whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
    }

    public function revenueThisMonth()
    {
        return $this->bookings()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('payment_status', 'paid')
            ->sum('total_amount');
    }

    // Subscription limit helpers
    public function maxRooms()
    {
        return $this->subscriptionPlan ? $this->subscriptionPlan->max_rooms : 0;
    }

    public function maxBranches()
    {
        return $this->subscriptionPlan ? $this->subscriptionPlan->max_branches : 0;
    }

    public function canAddRoom()
    {
        if (!$this->subscriptionPlan) return false;
        return $this->rooms()->count() < $this->maxRooms();
    }

    public function canAddBranch()
    {
        if (!$this->subscriptionPlan) return false;
        return $this->branches()->count() < $this->maxBranches();
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function isSubscribed(): bool
    {
        return $this->subscription && $this->subscription->isActive();
    }
}
