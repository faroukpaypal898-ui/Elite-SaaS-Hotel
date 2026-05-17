<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class Supplier extends Model
{
    protected $fillable = ['hotel_id', 'name', 'contact_person', 'email', 'phone', 'address', 'tax_number'];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
