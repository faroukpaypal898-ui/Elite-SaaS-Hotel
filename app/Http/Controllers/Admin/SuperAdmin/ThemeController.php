<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index(Request $request)
    {
        $themes = Theme::search($request->search)->paginate(12);
        return view('admin.superadmin.themes.index', compact('themes'));
    }

    public function toggle(Theme $theme)
    {
        $theme->is_active = !$theme->is_active;
        $theme->save();
        return back()->with('success', 'Theme status updated successfully.');
    }

    // Additional methods (create, edit, store, update, destroy) can be added here
}
