<?php

namespace App\Models\Traits;

use App\Models\Scopes\BranchScope;

trait HasBranchScope
{
    /**
     * Boot the trait.
     */
    public static function bootHasBranchScope(): void
    {
        static::addGlobalScope(new BranchScope);
    }
}
