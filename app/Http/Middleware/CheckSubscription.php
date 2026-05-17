<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Subscription;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Skip check if user is not in a hotel context or is superadmin
        if (!$user || !$user->hotel_id || $user->hasRole('super-admin')) {
            return $next($request);
        }

        $subscription = Subscription::where('hotel_id', $user->hotel_id)->latest()->first();

        if (!$subscription || !$subscription->isActive()) {
            // Allow access to billing page even if expired
            if ($request->routeIs('admin.billing.*')) {
                return $next($request);
            }

            return redirect()->route('admin.billing.index')->with('error', 'Your subscription has expired. Please renew to continue using the platform.');
        }

        return $next($request);
    }
}
