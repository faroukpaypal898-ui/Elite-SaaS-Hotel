<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

class PurchaseOrder extends Model
{
    protected $fillable = ['hotel_id', 'supplier_id', 'status', 'total_amount', 'received_at'];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
