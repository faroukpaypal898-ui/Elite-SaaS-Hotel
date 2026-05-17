<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

/**
 * FolioCharge — A charge posted to a guest's folio.
 *
 * Types: room_rate, fnb, spa, laundry, minibar, phone, manual, tax
 * All amounts are BIGINT (minor currency units / cents).
 *
 * @property int         $id
 * @property int         $folio_id
 * @property int         $hotel_id
 * @property string      $type
 * @property string      $description
 * @property float       $quantity
 * @property int         $unit_amount     BIGINT cents
 * @property int         $total_amount    BIGINT cents (unit_amount * quantity)
 * @property string|null $date
 * @property int|null    $reference_id
 * @property string|null $reference_type
 * @property string|null $posted_at
 * @property int|null    $posted_by
 * @property bool        $is_voided
 * @property string|null $voided_at
 */
class FolioCharge extends Model
{
    protected $fillable = [
        'folio_id', 'hotel_id', 'type', 'description',
        'quantity', 'unit_amount', 'total_amount',
        'date', 'reference_id', 'reference_type',
        'posted_at', 'posted_by', 'is_voided', 'voided_at',
    ];

    protected $casts = [
        'posted_at'    => 'datetime',
        'voided_at'    => 'datetime',
        'unit_amount'  => 'integer',
        'total_amount' => 'integer',
        'quantity'     => 'decimal:2',
        'is_voided'    => 'boolean',
        'date'         => 'date',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function folio()
    {
        return $this->belongsTo(Folio::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
