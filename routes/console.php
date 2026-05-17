<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('metrics:calculate')->dailyAt('01:00');

// OTA Sync Jobs (Sprint 9)
use App\Jobs\Sync\PullOTABookings;
use App\Jobs\Sync\NightReconciliationJob;
use App\Models\Hotel;

Schedule::call(function () {
    Hotel::where('is_active', true)->each(function ($hotel) {
        PullOTABookings::dispatch($hotel->id);
    });
})->everyFiveMinutes()->name('ota.pull-bookings');

Schedule::job(new NightReconciliationJob)->dailyAt('02:00')->name('ota.reconcile');

// Dynamic Pricing Projector — runs nightly, caches 30-day price projections (TASK-201)
use App\Jobs\PricingProjectorJob;

Schedule::call(function () {
    Hotel::where('is_active', true)->each(function ($hotel) {
        PricingProjectorJob::dispatch($hotel->id);
    });
})->dailyAt('00:30')->name('pricing.projector');

// GDPR Compliance — Anonymize data older than 3 years
Schedule::job(new \App\Jobs\GDPR\AnonymizeOldGuestsJob)->monthly()->name('gdpr.anonymize');

// Subscription Expiry Check
Schedule::call(function () {
    Hotel::where('subscription_status', 'active')
        ->where('subscription_end_date', '<', now()->addDays(7))
        ->each(function ($hotel) {
            // Send notification to owner
            \App\Models\Notification::send($hotel->owner, 'Subscription Expiring', 'Your subscription will expire in less than 7 days.');
        });
})->dailyAt('08:00')->name('subscription.check');

// Guest Reminders
Schedule::call(function () {
    \App\Models\Booking::where('status', 'confirmed')
        ->whereDate('check_in', now()->addDay())
        ->each(function ($booking) {
            // Send reminder email/push
        });
})->dailyAt('09:00')->name('guest.reminders');

// Clean Expired Impersonation Tokens & Guest Sessions
Schedule::call(function () {
    \App\Models\GuestSession::where('expires_at', '<', now())->delete();
})->hourly()->name('cleanup.sessions');
