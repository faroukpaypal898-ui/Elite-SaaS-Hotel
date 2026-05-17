<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * FolioPayment — Payment posted against a guest folio.
 *
 * @property int         $id
 * @property int         $folio_id
 * @property string      $method       cash|card|bank_transfer|loyalty_points|coupon|room_charge|complimentary
 * @property int         $amount       BIGINT cents (negative for refunds)
 * @property string      $currency
 * @property string|null $reference    Stripe payment intent ID, etc.
 * @property int|null    $processed_by
 * @property string      $processed_at
 * @property bool        $is_refund
 */
class FolioPayment extends Model
{
    protected $fillable = [
        'folio_id',
        'method',
        'amount',
        'currency',
        'reference',
        'processed_by',
        'processed_at',
        'is_refund',
    ];

    protected $casts = [
        'amount'       => 'integer',
        'processed_at' => 'datetime',
        'is_refund'    => 'boolean',
    ];

    public function folio()
    {
        return $this->belongsTo(Folio::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
