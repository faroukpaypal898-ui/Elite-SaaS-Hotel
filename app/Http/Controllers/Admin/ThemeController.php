<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Hotel;

class ThemeController extends Controller
{
    public function index()
    {
        $branch = app()->bound('branch') ? app('branch') : null;
        $hotel = app()->bound('tenant') ? app('tenant') : null;
        
        $activeTheme = $branch ? $branch->theme_name : ($hotel ? $hotel->theme_name : 'luxury');
        $primaryColor = $branch ? $branch->primary_color : ($hotel ? $hotel->primary_color : '#C9A961');

        $themes = [
            [
                'id' => 'luxury',
                'name' => 'Luxury Resort',
                'description' => 'A sophisticated, elegant theme perfect for high-end resorts and luxury hotels.',
                'image' => 'assets/frontend/img/slider/1.jpg',
                'default_color' => '#C9A961',
            ],
            [
                'id' => 'boutique',
                'name' => 'Boutique Urban',
                'description' => 'A modern, vibrant theme for city hotels and boutique spaces.',
                'image' => 'assets/frontend/img/slider/2.jpg',
                'default_color' => '#f43f5e',
            ],
            [
                'id' => 'heritage',
                'name' => 'Heritage Classic',
                'description' => 'A traditional, ornate theme for heritage properties and classic hotels.',
                'image' => 'assets/frontend/img/slider/4.jpg',
                'default_color' => '#8B5A2B',
            ]
        ];

        return view('admin.settings.theme', compact('themes', 'activeTheme', 'primaryColor', 'branch', 'hotel'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'theme_name' => 'required|string|in:luxury,boutique,heritage',
            'primary_color' => 'required|string|size:7',
        ]);

        $branch = app()->bound('branch') ? app('branch') : null;
        $hotel = app()->bound('tenant') ? app('tenant') : null;

        if ($branch) {
            $branch->update([
                'theme_name' => $request->theme_name,
                'primary_color' => $request->primary_color,
            ]);
            $message = 'Branch theme updated successfully.';
        } elseif ($hotel) {
            $hotel->update([
                'theme_name' => $request->theme_name,
                'primary_color' => $request->primary_color,
            ]);
            // If updating hotel, also update branches that don't have a theme set?
            // Usually we just let branches fallback to hotel if null, but they might have their own.
            $message = 'Hotel theme updated successfully.';
        } else {
            return back()->with('error', 'No active hotel or branch context found.');
        }

        return back()->with('success', $message);
    }
}
