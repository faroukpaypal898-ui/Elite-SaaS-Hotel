<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * LedgerEntry — A single debit or credit line within a journal entry.
 *
 * SSOT Constraint: Each line is either debit OR credit, not both.
 * All amounts are BIGINT (minor currency units / cents).
 *
 * @property int         $id
 * @property int         $hotel_id
 * @property int|null    $branch_id
 * @property int         $journal_entry_id
 * @property int         $account_id
 * @property int         $debit_amount       In cents (0 if credit line)
 * @property int         $credit_amount      In cents (0 if debit line)
 * @property string      $currency
 * @property float       $exchange_rate
 * @property int         $base_debit_amount  Converted to hotel base currency
 * @property int         $base_credit_amount
 * @property string|null $description
 */
class LedgerEntry extends Model
{
    protected $fillable = [
        'hotel_id',
        'branch_id',
        'journal_entry_id',
        'account_id',
        'debit_amount',
        'credit_amount',
        'currency',
        'exchange_rate',
        'base_debit_amount',
        'base_credit_amount',
        'description',
        // Legacy fields kept for backward compatibility
        'amount',
        'direction',
    ];

    protected $casts = [
        'debit_amount'       => 'integer',
        'credit_amount'      => 'integer',
        'base_debit_amount'  => 'integer',
        'base_credit_amount' => 'integer',
        'exchange_rate'      => 'decimal:6',
    ];

    // ─── Relationships ──────────────────────────────────────────

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // ─── Helpers ────────────────────────────────────────────────

    public function isDebit(): bool
    {
        return $this->debit_amount > 0;
    }

    public function isCredit(): bool
    {
        return $this->credit_amount > 0;
    }

    /**
     * Get the effective amount (positive value regardless of side).
     */
    public function effectiveAmount(): int
    {
        return $this->isDebit() ? $this->debit_amount : $this->credit_amount;
    }
}
