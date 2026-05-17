<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\ActivityLog;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HotelController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $hotels = Hotel::withCount(['rooms', 'bookings'])
            ->search($request->search)
            ->latest()
            ->paginate(10);
        return view('admin.superadmin.hotels.index', compact('hotels'));
    }

    public function create()
    {
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)->get();
        return view('admin.superadmin.hotels.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'country'       => 'nullable|string|max:100',
            'phone'         => 'nullable|string|max:50',
            'email'         => 'nullable|email|max:255',
            'timezone'      => 'nullable|string|max:50',
            'currency'      => 'nullable|string|max:3',
            'primary_color' => 'nullable|string|max:7',
            'subdomain'     => 'required|string|max:255|unique:hotels,subdomain',
            'theme_name'    => 'nullable|string|max:255',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'subscription_status' => 'required|string|in:active,trial,expired,suspended',
            'subscription_status' => 'required|string|in:active,trial,expired,suspended',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Hotel::create($validated);

        ActivityLog::log('hotel_created', null, ['name' => $validated['name'], 'subdomain' => $validated['subdomain']]);

        return redirect()->route('superadmin.hotels.index')
            ->with('success', 'Hotel "' . $validated['name'] . '" created successfully.');
    }

    public function show(Hotel $hotel)
    {
        $hotel->load(['subscriptionPlan', 'branches']);
        $totalBookings = \App\Models\Booking::where('hotel_id', $hotel->id)->count();
        $totalRevenue = \App\Models\Booking::where('hotel_id', $hotel->id)->where('payment_status', 'paid')->sum('total_amount');
        
        return view('admin.superadmin.hotels.show', compact('hotel', 'totalBookings', 'totalRevenue'));
    }

    public function edit(Hotel $hotel)
    {
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)->get();
        return view('admin.superadmin.hotels.edit', compact('hotel', 'plans'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'country'       => 'nullable|string|max:100',
            'phone'         => 'nullable|string|max:50',
            'email'         => 'nullable|email|max:255',
            'timezone'      => 'nullable|string|max:50',
            'currency'      => 'nullable|string|max:3',
            'primary_color' => 'nullable|string|max:7',
            'is_active'     => 'boolean',
            'subdomain'     => 'required|string|max:255|unique:hotels,subdomain,' . $hotel->id,
            'theme_name'    => 'nullable|string|max:255',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'subscription_status' => 'required|string|in:active,trial,expired,suspended',
        ]);

        $hotel->update($validated);

        ActivityLog::log('hotel_updated', $hotel, ['changes' => $validated]);

        return redirect()->route('superadmin.hotels.index')
            ->with('success', 'Hotel updated successfully.');
    }

    public function destroy(Hotel $hotel)
    {
        $hotelName = $hotel->name;
        $hotel->delete();

        ActivityLog::log('hotel_deleted', null, ['name' => $hotelName]);

        return redirect()->route('superadmin.hotels.index')
            ->with('success', 'Hotel deleted successfully.');
    }

    public function impersonate(Hotel $hotel)
    {
        // Generate a cryptographically secure random token
        $token = \Illuminate\Support\Str::random(64);

        // Store the impersonation data in Cache for 5 minutes (300 seconds)
        // Includes super admin identity for full audit trail
        \Illuminate\Support\Facades\Cache::put('impersonation_token_' . $token, [
            'user_id'          => auth()->id(),
            'hotel_id'         => $hotel->id,
            'super_admin_id'   => auth()->id(),
            'super_admin_name' => auth()->user()->name,
        ], now()->addMinutes(5));

        $appDomain = env('APP_DOMAIN', 'localhost');
        $port = request()->getPort() != 80 ? ':' . request()->getPort() : '';

        // Redirect to the tenant subdomain with the token
        $url = 'http://' . $hotel->subdomain . '.' . $appDomain . $port . '/impersonate-login?token=' . $token;

        ActivityLog::log('impersonation_started', $hotel, [
            'super_admin_name' => auth()->user()->name,
            'hotel_name'       => $hotel->name,
            'ip'               => request()->ip(),
        ]);

        return redirect()->away($url);
    }

    public function leaveImpersonation()
    {
        $hotelId = session('impersonating_hotel');
        session()->forget('impersonating_hotel');
        
        ActivityLog::log('impersonation_stopped', null, [], $hotelId);

        $appDomain = env('APP_DOMAIN', 'localhost');
        $port = request()->getPort() != 80 ? ':' . request()->getPort() : '';
        $adminUrl = 'http://admin.' . $appDomain . $port . '/superadmin/hotels';
        
        return redirect()->away($adminUrl)->with('success', 'Welcome back, Super Admin.');
    }
}
