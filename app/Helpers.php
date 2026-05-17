<?php

if (! function_exists('current_branch')) {
    /**
     * Get the branch currently resolved for this request.
     * Returns null when not in a branch context (hotel-level routes).
     *
     * @return \App\Models\Branch|null
     */
    function current_branch(): ?\App\Models\Branch
    {
        return app()->bound('branch') ? app('branch') : null;
    }
}

if (! function_exists('current_tenant')) {
    /**
     * Get the hotel tenant for the current request.
     *
     * @return \App\Models\Hotel|null
     */
    function current_tenant(): ?\App\Models\Hotel
    {
        return app()->bound('tenant') ? app('tenant') : null;
    }
}

if (! function_exists('branch_or_hotel')) {
    /**
     * Return branch value if in branch context, otherwise hotel value.
     * Useful for resolving theme, currency, primary_color etc.
     *
     * @param  string  $attribute
     * @param  mixed   $default
     * @return mixed
     */
    function branch_or_hotel(string $attribute, mixed $default = null): mixed
    {
        $branch = current_branch();
        $hotel  = current_tenant();

        return $branch?->$attribute ?? $hotel?->$attribute ?? $default;
    }
}
