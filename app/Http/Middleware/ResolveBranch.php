<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ResolveBranch Middleware
 *
 * Reads the {branch} route parameter (slug), verifies it belongs to the
 * current tenant hotel, and injects it into the IoC container as 'branch'.
 * This enables BranchScope and current_branch() helper to work automatically.
 */
class ResolveBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $branchSlug = $request->route('branch');

        // Support both slug string and already-resolved Branch model (route model binding)
        if ($branchSlug instanceof Branch) {
            $branch = $branchSlug;
        } else {
            $hotel = app()->bound('tenant') ? app('tenant') : null;

            $query = Branch::withoutGlobalScopes()->where('slug', $branchSlug)->where('is_active', true);

            if ($hotel) {
                $query->where('hotel_id', $hotel->id);
            }

            $branch = $query->first();
        }

        if (! $branch) {
            abort(404, 'Branch not found.');
        }

        // Inject into service container — BranchScope will pick this up
        app()->instance('branch', $branch);

        // Share with all Blade views
        view()->share('current_branch', $branch);

        return $next($request);
    }
}
