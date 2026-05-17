<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    /**
     * Staff roles that can access the admin panel (restricted by permissions/sidebar).
     * Super Admin & Hotel Admin have full access; staff roles see only their module.
     */
    private const STAFF_ROLES = [
        'Super Admin', 'Hotel Admin',
        'Accountant', 'Finance Manager',
        'HR Manager', 'Department Manager',
        'Front Desk Staff',
        'Chef', 'Housekeeper',
        'Maintenance Technician', 'Concierge',
        'Security Officer', 'Spa Manager',
        'Event Coordinator',
        'Revenue Manager', 'Laundry Manager',
        'Purchasing Officer', 'Guest Relations Manager',
        'Employee',
    ];

    public function handle(Request $request, \Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to access the admin panel.');
        }

        $user = auth()->user();

        // Check if user has any recognised staff/admin role
        if (!$user->hasAnyRole(self::STAFF_ROLES)) {
            return redirect()->route('login')->with('error', 'You do not have administrative access.');
        }

        // Super Admin can access any hotel
        if ($user->hasRole('Super Admin')) {
            return $next($request);
        }

        // All other roles must belong to the current tenant
        if (app()->bound('tenant') && $user->hotel_id !== app('tenant')->id) {
            abort(403, 'You do not have permission to access this hotel administration.');
        }

        return $next($request);
    }
}
