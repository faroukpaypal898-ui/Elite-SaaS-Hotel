<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class PlatformSettingsController extends Controller
{
    public function index()
    {
        // Fetch platform settings (hotel_id is null)
        $settings = Setting::withoutGlobalScope('tenant')
                           ->whereNull('hotel_id')
                           ->get()
                           ->pluck('value', 'key');
                           
        return view('admin.superadmin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->only([
            'platform_site_name',
            'platform_logo',
            'platform_login_bg',
            'platform_footer_text'
        ]);

        foreach ($data as $key => $value) {
            Setting::withoutGlobalScope('tenant')->updateOrCreate(
                ['key' => $key, 'hotel_id' => null],
                [
                    'value' => $value,
                    'display_name' => ucwords(str_replace(['platform_', '_'], ['', ' '], $key)),
                    'group' => 'branding'
                ]
            );
        }

        return back()->with('success', 'Platform branding updated successfully.');
    }
}
