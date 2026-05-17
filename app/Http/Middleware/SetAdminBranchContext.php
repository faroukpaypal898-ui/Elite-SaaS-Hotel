<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetAdminBranchContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // 1. Handle branch switching from URL (Query Parameter only)
        if ($request->query->has('branch_id')) {
            $requestedBranchId = $request->query('branch_id');
            
            if ($requestedBranchId === 'all' && $user->hasRole(['Super Admin', 'Hotel Admin'])) {
                session()->forget('admin_active_branch_id');
            } else {
                // Verify access to this branch
                $branch = Branch::withoutGlobalScopes()->find($requestedBranchId);
                
                if ($branch) {
                    $canAccess = $user->hasRole(['Super Admin', 'Hotel Admin']) || $user->branch_id == $branch->id;
                    if ($canAccess) {
                        session(['admin_active_branch_id' => $branch->id]);
                    }
                }
            }
            
            // Redirect to the same page without the query parameter for a clean URL
            return redirect($request->fullUrlWithoutQuery('branch_id'));
        }

        // 2. Inject active branch into container if set in session
        $activeBranchId = session('admin_active_branch_id');
        
        // If no session branch but user is a Branch Manager, default to their branch
        if (!$activeBranchId && $user->hasRole('Branch Manager') && $user->branch_id) {
            $activeBranchId = $user->branch_id;
        }

        if ($activeBranchId) {
            $branch = Branch::withoutGlobalScopes()->find($activeBranchId);
            if ($branch) {
                app()->instance('branch', $branch);
                view()->share('current_branch', $branch);
            }
        }

        return $next($request);
    }
}
