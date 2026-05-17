<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function impersonate(Hotel $hotel)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403);
        }

        session(['impersonating_hotel' => $hotel->id]);
        session(['original_user_id' => auth()->id()]);

        return redirect()->route('admin.dashboard')->with('success', "Now impersonating {$hotel->name}");
    }

    public function leave()
    {
        session()->forget(['impersonating_hotel', 'original_user_id', 'impersonating_admin_name']);
        
        $appDomain = env('APP_DOMAIN', 'localhost');
        $port = request()->getPort() != 80 ? ':' . request()->getPort() : '';
        $adminUrl = 'http://admin.' . $appDomain . $port . '/superadmin/hotels';
        
        return redirect()->away($adminUrl)->with('success', 'Stopped impersonating.');
    }

    public function loginViaToken(Request $request)
    {
        $token = $request->query('token');
        $data = \Illuminate\Support\Facades\Cache::pull('impersonation_token_' . $token);

        if (!$data) {
            return redirect()->route('login')->with('error', 'Invalid or expired impersonation token.');
        }

        session([
            'impersonating_hotel'      => $data['hotel_id'],
            'original_user_id'         => $data['super_admin_id'],
            'impersonating_admin_name' => $data['super_admin_name']
        ]);

        return redirect()->route('admin.dashboard')->with('success', "Access granted via Impersonation Mode.");
    }
}
