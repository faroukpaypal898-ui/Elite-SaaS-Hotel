<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BranchAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // 1. Hotel Admins and Super Admins can access any branch within their scope
        if ($user->hasRole(['Super Admin', 'Hotel Admin'])) {
            return $next($request);
        }

        // 2. Branch Managers can only access their assigned branch
        if ($user->hasRole('Branch Manager')) {
            // Get branch from route (e.g. /admin/branch/{branch}/dashboard)
            $branch = $request->route('branch');
            
            // If the route has no explicit {branch} binding, check if the current
            // authenticated user has a branch_id set, meaning they are bound to it.
            $branchId = $branch instanceof Branch ? $branch->id : (is_numeric($branch) ? $branch : null);
            
            if ($branchId && $user->branch_id == $branchId) {
                return $next($request);
            }
            
            // If no specific branch is requested, but user is a branch manager, allow
            // if we are in a globally scoped route where BranchScope is applying automatically.
            if (!$branchId && $user->branch_id) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized access to this branch dashboard.');
    }
}
