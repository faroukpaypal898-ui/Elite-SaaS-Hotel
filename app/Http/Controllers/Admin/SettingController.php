<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Show the settings management page.
     */
    public function index()
    {
        // Fetch all settings and force grouping by their 'group' column
        $settings = Setting::orderBy('id', 'asc')->get()->groupBy('group');
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Bulk update settings.
     */
    public function update(Request $request)
    {
        $data = $request->except('_token');

        // First, handle all settings that exist in the database but might be missing from request (like unchecked toggles)
        $allSettings = Setting::all();
        
        foreach ($allSettings as $setting) {
            if ($setting->type === 'toggle') {
                $setting->update(['value' => $request->has($setting->key) ? '1' : '0']);
            }
        }

        // Then handle the rest of the data
        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            
            if ($setting) {
                // Skip toggles as we handled them above
                if ($setting->type === 'toggle') continue;

                if ($setting->type === 'file' && $request->hasFile($key)) {
                    $file = $request->file($key);
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('settings', $filename, 'public');
                    $setting->update(['value' => 'storage/' . $path]);
                } else {
                    $setting->update(['value' => $value]);
                }
            }
        }

        return redirect()->back()->with('success', 'Site settings updated successfully.');
    }
}
