<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasBranchScope;
use App\Models\Scopes\HotelScope;

/**
 * Folio — Guest running tab during stay.
 *
 * Opened at check-in, closed at checkout.
 * balance = total_charges - total_payments
 *
 * @property int         $id
 * @property int         $hotel_id
 * @property int         $branch_id
 * @property int         $booking_id
 * @property int|null    $guest_id
 * @property string|null $folio_number      FL-2026-00001
 * @property string      $status            open|closed|transferred|voided
 * @property int         $total_charges     BIGINT cents
 * @property int         $total_payments    BIGINT cents
 * @property int         $balance           BIGINT cents (charges - payments)
 * @property string      $currency
 */
class Folio extends Model
{
    use HasBranchScope;

    protected $fillable = [
        'hotel_id', 'branch_id', 'booking_id', 'guest_id',
        'folio_number', 'status', 'total_charges', 'total_payments',
        'balance', 'currency', 'invoice_id',
        'opened_at', 'closed_at',
    ];

    protected $casts = [
        'opened_at'      => 'datetime',
        'closed_at'      => 'datetime',
        'total_charges'  => 'integer',
        'total_payments' => 'integer',
        'balance'        => 'integer',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    // ─── State Helpers ──────────────────────────────────────────

    public function isOpen(): bool   { return $this->status === 'open'; }
    public function isClosed(): bool { return $this->status === 'closed'; }

    // ─── Relationships ──────────────────────────────────────────

    public function hotel()    { return $this->belongsTo(Hotel::class); }
    public function branch()   { return $this->belongsTo(Branch::class); }
    public function booking()  { return $this->belongsTo(Booking::class); }
    public function guest()    { return $this->belongsTo(User::class, 'guest_id'); }

    public function charges()
    {
        return $this->hasMany(FolioCharge::class);
    }

    public function payments()
    {
        return $this->hasMany(FolioPayment::class);
    }

    /**
     * @deprecated Use FolioService::recalculateBalance() instead.
     */
    public function refreshBalance(): int
    {
        $charges = (int) $this->charges()->where('is_voided', false)->sum('total_amount');
        $payments = (int) $this->payments()->sum('amount');
        $balance = $charges - $payments;

        $this->update([
            'total_charges'  => $charges,
            'total_payments' => $payments,
            'balance'        => $balance,
        ]);

        return $balance;
    }
}
