<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global Scope to automatically filter all queries by the authenticated user's hotel_id.
 *
 * This is the critical Multi-Tenancy isolation layer.
 * Without this, a Hotel Admin could see data belonging to other hotels.
 *
 * Usage: Add `static::addGlobalScope(new HotelScope());` inside `booted()` of any Model
 * that has a hotel_id column.
 */
class HotelScope implements Scope
{
    protected static $resolving = false;

    public function apply(Builder $builder, Model $model): void
    {
        if (self::$resolving) {
            return;
        }

        self::$resolving = true;

        try {
            $hotelId = null;

            // Priority 1: Impersonation session (for Super Admins)
            if (session()->has('impersonating_hotel')) {
                $hotelId = session('impersonating_hotel');
            } 
            // Priority 2: Tenant bound to container (Public routes / Frontend)
            else if (app()->bound('tenant') && app('tenant')) {
                $hotelId = app('tenant')->id;
            }
            // Priority 3: Authenticated User's own hotel_id
            else if (auth()->check() && auth()->user()->hotel_id) {
                $hotelId = auth()->user()->hotel_id;
            }

            if ($hotelId) {
                $table = $model->getTable();
                $builder->where("{$table}.hotel_id", $hotelId);
            }
        } finally {
            self::$resolving = false;
        }
    }
}
