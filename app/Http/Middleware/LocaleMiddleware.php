<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class LocaleMiddleware
{
    /**
     * Supported locales.
     */
    protected array $supported = ['en', 'ar', 'fr'];

    /**
     * Handle an incoming request.
     * Priority: User DB preference → Session → Hotel default → App default
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $locale = $this->resolveLocale($request);

        App::setLocale($locale);
        Carbon::setLocale($locale);
        Session::put('locale', $locale);

        return $next($request);
    }

    protected function resolveLocale(Request $request): string
    {
        // 1. Authenticated user's saved preference
        if (auth()->check() && auth()->user()->locale) {
            $userLocale = auth()->user()->locale;
            if (in_array($userLocale, $this->supported)) {
                return $userLocale;
            }
        }

        // 2. Session preference (guest or after switching)
        $sessionLocale = Session::get('locale');
        if ($sessionLocale && in_array($sessionLocale, $this->supported)) {
            return $sessionLocale;
        }

        // 3. Hotel default locale from settings (for tenant subdomains)
        try {
            if (app()->bound('tenant')) {
                $hotelLocale = \App\Models\Setting::get('default_locale', 'en');
                if (in_array($hotelLocale, $this->supported)) {
                    return $hotelLocale;
                }
            }
        } catch (\Throwable) {
            // Silently fall through if tenant context not available
        }

        // 4. App / .env default
        return config('app.locale', 'en');
    }
}
