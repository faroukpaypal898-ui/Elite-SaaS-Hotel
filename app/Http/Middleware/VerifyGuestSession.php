<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\GuestSession;

class VerifyGuestSession
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token');

        if (!$token) {
            return abort(403, 'Guest token is missing.');
        }

        $session = GuestSession::where('token', $token)
            ->with(['booking.room', 'hotel'])
            ->first();

        if (!$session || !$session->isValid()) {
            return abort(401, 'Guest session has expired or is invalid.');
        }

        // Update last activity
        $session->update(['last_activity_at' => now()]);

        // Attach to request for easy access in controllers
        $request->attributes->add(['guest_session' => $session]);

        return $next($request);
    }
}
