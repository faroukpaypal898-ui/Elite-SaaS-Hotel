<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformBroadcast extends Model
{
    use \App\Traits\Searchable;

    protected $searchable = ['title', 'message'];
    protected $guarded = [];

    protected $casts = [
        'is_active'      => 'boolean',
        'is_dismissible' => 'boolean',
        'starts_at'      => 'datetime',
        'ends_at'       => 'datetime',
    ];

    /**
     * Scope for currently active broadcasts within valid dates.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where(function($q) {
                         $q->whereNull('starts_at')
                           ->orWhere('starts_at', '<=', now());
                     })
                     ->where(function($q) {
                         $q->whereNull('ends_at')
                           ->orWhere('ends_at', '>=', now());
                     });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
