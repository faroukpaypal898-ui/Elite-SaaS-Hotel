<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class InventoryItem extends Model
{
    protected $fillable = [
        'hotel_id', 'name', 'category', 'unit', 'current_stock', 'min_stock_level', 
        'last_purchase_price', 'is_linen', 'dirty_stock', 'in_laundry_stock', 
        'in_rooms_stock', 'damaged_stock'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function scopeIsLaundryAsset($query)
    {
        return $query->where(function($q) {
            $q->whereIn('category', ['Linen', 'Uniform', 'Furnishing'])
              ->orWhere('is_linen', true);
        });
    }

    public function scopeIsLinen($query)
    {
        return $query->where('is_linen', true);
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->min_stock_level;
    }

    public function getTotalStockAttribute()
    {
        return $this->current_stock + $this->dirty_stock + $this->in_laundry_stock + $this->in_rooms_stock;
    }

    /**
     * Movement Logic
     */
    public function collectDirty(int $qty)
    {
        if ($this->in_rooms_stock < $qty) return false;
        $this->decrement('in_rooms_stock', $qty);
        $this->increment('dirty_stock', $qty);
        return true;
    }

    public function dispatchToLaundry(int $qty)
    {
        if ($this->dirty_stock < $qty) return false;
        $this->decrement('dirty_stock', $qty);
        $this->increment('in_laundry_stock', $qty);
        return true;
    }

    public function returnFromLaundry(int $qty)
    {
        if ($this->in_laundry_stock < $qty) return false;
        $this->decrement('in_laundry_stock', $qty);
        $this->increment('current_stock', $qty);
        return true;
    }

    public function deployToRooms(int $qty)
    {
        if ($this->current_stock < $qty) return false;
        $this->decrement('current_stock', $qty);
        $this->increment('in_rooms_stock', $qty);
        return true;
    }

    public function reportDamage(int $qty, string $fromState = 'current_stock')
    {
        if ($this->$fromState < $qty) return false;
        $this->decrement($fromState, $qty);
        $this->increment('damaged_stock', $qty);
        return true;
    }
}
