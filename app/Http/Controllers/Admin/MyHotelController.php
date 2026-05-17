<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MyHotelController extends Controller
{
    public function index()
    {
        $hotel = app('tenant');

        if (!$hotel && !auth()->user()->hasRole('Super Admin')) {
            $subdomain = request()->route('subdomain');
            return redirect()->route('admin.dashboard', ['subdomain' => $subdomain])->with('error', 'No hotel profile found for your account.');
        }

        $themes = \App\Models\Theme::where('is_active', true)->get();
        return view('admin.my-hotel.index', compact('hotel', 'themes'));
    }

    public function update(Request $request)
    {
        $hotel = app('tenant');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'timezone' => 'nullable|string|max:50',
            'currency' => 'nullable|string|max:3',
            'primary_color' => 'nullable|string|max:7',
            'theme_name' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($hotel->logo) {
                Storage::disk('public')->delete($hotel->logo);
            }
            $validated['logo'] = $request->file('logo')->store('hotels/logos', 'public');
        }

        $hotel->update($validated);

        return redirect()->back()->with('success', 'Hotel profile updated successfully.');
    }
}
