<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ImpersonationController extends Controller
{
    /**
     * Handle the impersonation login via a secure token.
     */
    public function login(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect('/login')->with('error', 'Authentication token missing.');
        }

        $cacheKey = 'impersonation_token_' . $token;
        $data = Cache::get($cacheKey);

        if (!$data) {
             return redirect('/login')->with('error', 'Your impersonation session has expired. Please try again from the super admin panel.');
        }

        $userId  = $data['user_id'];
        $hotelId = $data['hotel_id'];

        // Attempt to find the real Hotel Admin for this hotel for a truer experience
        $hotelAdmin = User::where('hotel_id', $hotelId)
            ->whereHas('roles', function($q) { $q->where('name', 'Hotel Admin'); })
            ->first();

        $user = $hotelAdmin ?: User::find($userId);

        if (!$user) {
            return redirect('/login')->with('error', 'Target user not found.');
        }

        // ✅ Clear the token immediately — one-time use only
        Cache::forget($cacheKey);

        // Log the user in on this domain
        Auth::login($user);

        // ✅ Full audit trail
        \App\Models\ActivityLog::create([
            'hotel_id'     => $hotelId,
            'user_id'      => $data['super_admin_id'] ?? $user->id,
            'action'       => 'impersonation_login',
            'subject_type' => 'App\\Models\\Hotel',
            'subject_id'   => $hotelId,
            'ip_address'   => $request->ip(),
            'properties'   => [
                'impersonator_id'   => $data['super_admin_id'] ?? null,
                'impersonator_name' => $data['super_admin_name'] ?? 'Super Admin',
                'logged_in_as'      => $user->email,
            ],
        ]);

        // ✅ Store enough info in session to show the banner
        session([
            'impersonating_hotel'      => $hotelId,
            'impersonating_admin_name' => $data['super_admin_name'] ?? 'Super Admin',
        ]);

        // Clean subdomain extraction (handle ports and extra dots)
        $host = $request->getHost();
        $appDomain = env('APP_DOMAIN', 'localhost');
        $subdomain = str_replace('.' . $appDomain, '', $host);

        return redirect()->route('admin.dashboard', ['subdomain' => $subdomain])
            ->with('success', "Logged in as {$user->name}. You are in impersonation mode.");
    }
}
