<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GuestThemeRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppearanceController extends Controller
{
    protected $themeRegistry;

    public function __construct(GuestThemeRegistry $themeRegistry)
    {
        $this->themeRegistry = $themeRegistry;
    }

    /**
     * Display appearance settings.
     */
    public function index()
    {
        $hotel = current_tenant();
        $branch = current_branch();
        $themes = $this->themeRegistry->available();
        
        $activeTheme = $branch ? $branch->theme_name : $hotel->theme_name;
        if (!$activeTheme) $activeTheme = 'luxury';

        return view('admin.appearance.index', compact('hotel', 'branch', 'themes', 'activeTheme'));
    }

    /**
     * Update appearance settings.
     */
    public function update(Request $request)
    {
        $hotel = current_tenant();
        $branch = current_branch();

        $request->validate([
            'theme_name' => 'required|string',
            'primary_color' => 'required|string|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            'logo' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:5120',
            'description' => 'nullable|string',
        ]);

        $data = [
            'theme_name' => $request->theme_name,
            'primary_color' => $request->primary_color,
            'description' => $request->description,
        ];

        // Handle Logo
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // Handle Cover Image
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($branch) {
            $branch->update($data);
        } else {
            $hotel->update($data);
        }

        return redirect()->back()->with('success', __('admin.appearance_updated_successfully'));
    }
}
