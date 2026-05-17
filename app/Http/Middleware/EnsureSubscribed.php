<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureSubscribed
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // 1. Bypass for Super Admins
        if (!$user || $user->hasRole('Super Admin')) {
            return $next($request);
        }

        // 2. Allow access to subscription/billing page to avoid infinite redirect
        if ($request->routeIs('admin.billing.*')) {
            return $next($request);
        }

        // 3. Enforce active subscription for Hotel Admins
        $hotel = $user->hotel;

        if (!$hotel || !$hotel->isSubscribed()) {
            return redirect()->route('admin.billing.index')
                ->with('error', 'Your subscription is currently inactive. Please renew to access the dashboard.');
        }

        return $next($request);
    }
}
