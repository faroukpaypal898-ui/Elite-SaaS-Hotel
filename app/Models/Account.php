<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\HotelScope;

/**
 * Account — Chart of Accounts entry.
 *
 * SSOT CoA Range:
 *   1000-1999: Assets
 *   2000-2999: Liabilities
 *   3000-3999: Equity
 *   4000-4999: Revenue
 *   5000-5999: Expenses
 *
 * @property int         $id
 * @property int         $hotel_id
 * @property int|null    $branch_id
 * @property int|null    $parent_id       Hierarchical CoA
 * @property string      $code            e.g., '4010'
 * @property string      $name
 * @property string      $type            asset|liability|equity|income|expense
 * @property string|null $subtype         e.g., 'current_asset'
 * @property string      $currency
 * @property bool        $is_system       System accounts cannot be deleted
 * @property bool        $is_active
 */
class Account extends Model
{
    protected $fillable = [
        'hotel_id',
        'branch_id',
        'parent_id',
        'name',
        'code',
        'type',
        'subtype',
        'currency',
        'is_system',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    // ─── Relationships ──────────────────────────────────────────

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    public function ledgerEntries()
    {
        return $this->hasMany(LedgerEntry::class);
    }

    // ─── Balance Computation ────────────────────────────────────

    /**
     * Calculate the current balance for this account.
     *
     * For Asset/Expense accounts: balance = SUM(debits) - SUM(credits)
     * For Liability/Equity/Income accounts: balance = SUM(credits) - SUM(debits)
     */
    public function currentBalance(): int
    {
        $debits = (int) $this->ledgerEntries()->sum('debit_amount');
        $credits = (int) $this->ledgerEntries()->sum('credit_amount');

        return in_array($this->type, ['asset', 'expense'])
            ? $debits - $credits
            : $credits - $debits;
    }
}
