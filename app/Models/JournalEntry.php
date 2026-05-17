<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\HotelScope;
use App\Models\Traits\HasBranchScope;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class JournalEntry extends Model
{
    use HasBranchScope, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'hotel_id',
        'branch_id',
        'entry_number',
        'date',
        'description',
        'type',
        'status',
        'reference_type',
        'reference_id',
        'posted_by',
        'posted_at',
        'locked_at',
        'reversed_by_entry_id',
        'created_by',
    ];

    protected $casts = [
        'date'      => 'date',
        'posted_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    // ─── State Helpers ──────────────────────────────────────────

    public function isDraft(): bool    { return $this->status === 'draft'; }
    public function isPosted(): bool   { return $this->status === 'posted'; }
    public function isLocked(): bool   { return $this->status === 'locked'; }
    public function isReversed(): bool { return $this->status === 'reversed'; }

    // ─── Relationships ──────────────────────────────────────────

    public function ledgerEntries()
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function postedByUser()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function reversalEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'reversed_by_entry_id');
    }

    // ─── Computed ───────────────────────────────────────────────

    public function totalDebits(): int
    {
        return (int) $this->ledgerEntries()->sum('debit_amount');
    }

    public function totalCredits(): int
    {
        return (int) $this->ledgerEntries()->sum('credit_amount');
    }

    public function isBalanced(): bool
    {
        return $this->totalDebits() === $this->totalCredits();
    }
}
