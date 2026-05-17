<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleSwitchController extends Controller
{
    protected array $supported = ['en', 'ar', 'fr'];

    public function switch(Request $request)
    {
        $locale = $request->input('locale');

        if (!in_array($locale, $this->supported)) {
            abort(422, 'Unsupported locale');
        }

        // Persist to DB if the user is authenticated
        if (auth()->check()) {
            auth()->user()->update(['locale' => $locale]);
        }

        // Always persist to session for the current browser
        Session::put('locale', $locale);

        return redirect()->back()->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
