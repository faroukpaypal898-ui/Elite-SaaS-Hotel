<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\HotelScope;

class Expense extends Model
{
    use HasFactory, \App\Traits\Searchable;

    protected $searchable = ['description', 'category', 'amount'];

    protected $fillable = [
        'hotel_id',
        'category',
        'description',
        'amount',
        'currency_code',
        'expense_date',
        'receipt_path',
        'account_id',
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new HotelScope);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
