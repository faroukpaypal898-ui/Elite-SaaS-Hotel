<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;

class Restaurant extends Model
{
    use HasFactory, HasBranchScope;
    protected $fillable = ['hotel_id', 'branch_id', 'name', 'slug', 'description', 'image', 'type', 'is_active'];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function categories()
    {
        return $this->hasMany(MenuCategory::class)->orderBy('sort_order');
    }

    public function orders()
    {
        return $this->hasMany(RestaurantOrder::class);
    }

    public function menuItems()
    {
        return $this->hasManyThrough(MenuItem::class, MenuCategory::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
