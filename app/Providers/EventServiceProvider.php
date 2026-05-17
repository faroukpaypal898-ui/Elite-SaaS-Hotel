<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

// Events
use App\Events\Booking\BookingCreated;
use App\Events\HR\PayrollApproved;
use App\Events\Financial\PaymentReceived;
use App\Events\Financial\FolioClosed;
use App\Events\Financial\JournalEntryPosted;
use App\Events\PricingRuleUpdated;
use App\Events\RoomStatusChanged;

// Listeners
use App\Listeners\Financial\ProcessBookingRevenue;
use App\Listeners\Financial\ProcessPaymentEntry;
use App\Listeners\Financial\ProcessPayrollApproved;
use App\Listeners\SyncWithChannelManager;
use App\Listeners\SyncRateToOTA;
use App\Listeners\AutomateOperationalWorkflows;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     */
    protected $listen = [
        // Financial Lifecycle
        BookingCreated::class => [
            ProcessBookingRevenue::class,
            SyncWithChannelManager::class,
        ],
        PaymentReceived::class => [
            ProcessPaymentEntry::class,
        ],
        PayrollApproved::class => [
            ProcessPayrollApproved::class,
        ],
        
        // Channel & Pricing
        PricingRuleUpdated::class => [
            SyncRateToOTA::class,
        ],
        
        // Operational Workflows
        RoomStatusChanged::class => [
            AutomateOperationalWorkflows::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
