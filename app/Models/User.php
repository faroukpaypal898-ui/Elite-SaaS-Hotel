<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable as ScoutSearchable;
use App\Traits\Searchable as CustomSearchable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles, ScoutSearchable, CustomSearchable;


    protected $searchable = ['name', 'email', 'whatsapp_phone'];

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
            'email' => $this->email,
            'whatsapp_phone' => $this->whatsapp_phone,
            'hotel_id' => $this->hotel_id,
            'loyalty_tier' => $this->loyalty_tier,
        ];
    }
    
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'whatsapp_phone',
        'hotel_id',
        'locale',
        'loyalty_points_balance',
        'loyalty_tier',
        'loyalty_points_total_earned',
        'job_title_id',
        'department_id',
    ];

    public function loyaltyTransactions()
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole([
            'Super Admin', 'Hotel Admin',
            'Accountant', 'Finance Manager',
            'HR Manager', 'Department Manager',
            'Front Desk Staff',
            'Chef', 'Housekeeper',
            'Maintenance Technician', 'Concierge',
            'Security Officer', 'Spa Manager',
            'Event Coordinator',
            'Revenue Manager', 'Laundry Manager',
            'Purchasing Officer', 'Guest Relations Manager',
            'Employee',
        ]);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function employeeProfile()
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    public function jobTitle()
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'assigned_to');
    }

    public function requestedServices()
    {
        return $this->hasMany(ServiceRequest::class, 'requested_by');
    }
}
