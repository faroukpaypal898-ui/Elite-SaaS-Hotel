<?php
 
namespace App\Providers;
 
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use App\Models\LeaveRequest;
use App\Models\PayrollRecord;
use App\Policies\BookingPolicy;
use App\Policies\HR\LeavePolicy;
use App\Policies\HR\PayrollPolicy;
 
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register GuestThemeRegistry as a singleton
        $this->app->singleton(\App\Services\GuestThemeRegistry::class, function () {
            return new \App\Services\GuestThemeRegistry();
        });
    }
 
    public function boot(): void
    {
        \App\Models\ServiceRequest::observe(\App\Observers\ServiceRequestObserver::class);
 
        DB::whenQueryingForLongerThan(500, function (Connection $connection, $event) {
            Log::warning("Slow query detected: {$event->sql}", [
                'bindings' => $event->bindings,
                'time' => $event->time,
                'connection' => $connection->getName(),
            ]);
        });
 
        // --- Authorization Policies ---
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Room::class, RoomPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(LeaveRequest::class, LeavePolicy::class);
        Gate::policy(PayrollRecord::class, PayrollPolicy::class);
 
        // Share system settings with all views dynamically
        try {
            if (!app()->runningInConsole() && Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
                View::share('settings', $settings);
            }
        } catch (\Exception $e) {
            // Silently fail if DB is not ready
        }
 
        // Share current hotel branding & Platform Branding
        View::composer('*', function ($view) {
            $hotel = null;
            
            // 1. Always provide platform branding (Global settings)
            if (Schema::hasTable('settings')) {
                $platformSettings = \App\Models\Setting::withoutGlobalScope('tenant')
                    ->whereNull('hotel_id')
                    ->where('group', 'branding')
                    ->get()
                    ->pluck('value', 'key');
                $view->with('platform_branding', $platformSettings);
            }
 
            // 2. Resolve Hotel Tenant
            if (app()->bound('tenant')) {
                $hotel = app('tenant');
            } elseif (auth()->check() && auth()->user()->hotel_id) {
                $hotel = \App\Models\Hotel::find(auth()->user()->hotel_id);
            }
 
            if ($hotel) {
                $view->with('current_hotel', $hotel);
                \Illuminate\Support\Facades\URL::defaults(['subdomain' => $hotel->subdomain]);
            }
        });
 
        if (!app()->runningInConsole()) {
            Schema::defaultStringLength(191);
        }
 
        // Register Global Platform Broadcast Service
        View::composer('admin.*', \App\Http\ViewComposers\PlatformBroadcastComposer::class);
        View::composer('layouts.admin', \App\Http\ViewComposers\PlatformBroadcastComposer::class);
 
        // Observers
        \App\Models\Branch::observe(\App\Observers\BranchObserver::class);
        \App\Models\EmployeeProfile::observe(\App\Observers\EmployeeProfileObserver::class);
        \App\Models\JournalEntry::observe(\App\Observers\JournalEntryObserver::class);
        \App\Models\Hotel::observe(\App\Observers\HotelObserver::class);
    }
}
