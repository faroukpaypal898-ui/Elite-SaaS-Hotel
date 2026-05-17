<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\PayPalWebhookController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BookingProcessController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomVariantController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\GuestPortalController;
use App\Http\Controllers\GuestChatController;

// Dynamically determine domain base
$appDomain = env('APP_DOMAIN', 'localhost');
$adminDomain = 'admin.' . $appDomain;

// ==========================================
// 0. ── PAYMENT WEBHOOKS (No CSRF / Auth) ─
// ==========================================
// These endpoints receive server-to-server POST requests from Stripe/PayPal.
// They MUST be excluded from CSRF middleware — verified by signature instead.
Route::withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->prefix('webhooks')
    ->name('webhooks.')
    ->group(function () {
        Route::post('/stripe/{hotel}', [StripeWebhookController::class, 'handle'])->name('stripe');
        Route::post('/stripe-saas', [\App\Http\Controllers\Api\Webhooks\StripeSaaSWebhookController::class, 'handle'])->name('stripe.saas');
        Route::post('/paypal', [PayPalWebhookController::class, 'handle'])->name('paypal');
        // OTA Channels — receives reservations from Booking.com, Expedia, Airbnb
        Route::post('/ota/{channel}', [\App\Http\Controllers\Api\Webhooks\OtaWebhookController::class, 'handle'])->name('ota');
    });

// ==========================================
// LOCALE SWITCHER (global, all domains)
// ==========================================
Route::post('/locale/switch', [\App\Http\Controllers\LocaleSwitchController::class, 'switch'])->name('locale.switch');

// Temporary GET logout for debugging
Route::get('/logout-fast', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('login');
})->name('logout.fast');

// ==========================================
// 1. ── SUPER ADMIN DOMAIN ────────────────
// ==========================================
Route::domain($adminDomain)->group(function () {
    Route::get('/', function () {
        return redirect()->route('superadmin.hotels.index');
    });

    Route::middleware(['auth', 'admin', 'role:Super Admin,web'])->prefix('superadmin')->name('superadmin.')->group(function () {
        // Dashboard
        Route::get('dashboard', [\App\Http\Controllers\Admin\SuperAdmin\SuperAdminDashboardController::class, 'index'])->name('dashboard');

        // Hotels
        Route::resource('hotels', \App\Http\Controllers\Admin\SuperAdmin\HotelController::class)->except(['show']);
        Route::get('hotels/{hotel}/show', [\App\Http\Controllers\Admin\SuperAdmin\HotelController::class, 'show'])->name('hotels.show');
        Route::post('hotels/{hotel}/impersonate', [\App\Http\Controllers\Admin\SuperAdmin\HotelController::class, 'impersonate'])->name('impersonate');
        Route::get('leave-impersonation', [\App\Http\Controllers\SuperAdmin\ImpersonationController::class, 'leave'])->name('impersonate.leave');

        // Subscription Plans
        Route::resource('plans', \App\Http\Controllers\Admin\SuperAdmin\SubscriptionPlanController::class)->except(['show']);

        // Platform Analytics
        Route::get('analytics', [\App\Http\Controllers\Admin\SuperAdmin\PlatformAnalyticsController::class, 'index'])->name('analytics');

        // Activity Log
        Route::get('activity-log', [\App\Http\Controllers\Admin\SuperAdmin\ActivityLogController::class, 'index'])->name('activity-log');
        
        // Platform Payment Settings
        Route::get('payment-settings', [\App\Http\Controllers\Admin\SuperAdmin\PaymentGatewayController::class, 'index'])->name('payment-settings.index');
        Route::put('payment-settings/{gateway}', [\App\Http\Controllers\Admin\SuperAdmin\PaymentGatewayController::class, 'update'])->name('payment-settings.update');

        // Support Tickets
        Route::prefix('support')->name('support.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SuperAdmin\SupportTicketController::class, 'index'])->name('index');
            Route::get('/{ticket}', [\App\Http\Controllers\Admin\SuperAdmin\SupportTicketController::class, 'show'])->name('show');
            Route::post('/{ticket}/reply', [\App\Http\Controllers\Admin\SuperAdmin\SupportTicketController::class, 'reply'])->name('reply');
            Route::post('/{ticket}/close', [\App\Http\Controllers\Admin\SuperAdmin\SupportTicketController::class, 'close'])->name('close');
        });

        // Platform Billing
        Route::get('billing', [\App\Http\Controllers\Admin\SuperAdmin\BillingController::class, 'index'])->name('billing.index');
        Route::get('billing/{invoice}/download', [\App\Http\Controllers\Admin\SuperAdmin\BillingController::class, 'download'])->name('billing.download');

        // System Broadcasts
        Route::resource('broadcasts', \App\Http\Controllers\Admin\SuperAdmin\BroadcastController::class);

        // System Health Monitor
        Route::get('system-health', [\App\Http\Controllers\Admin\SuperAdmin\SystemHealthController::class, 'index'])->name('system-health');

        // Knowledge Base (SuperAdmin CRUD)
        Route::resource('knowledge-base', \App\Http\Controllers\Admin\SuperAdmin\KnowledgeBaseController::class)->except(['show']);

        // Theme Library
        Route::get('/themes', [\App\Http\Controllers\Admin\SuperAdmin\ThemeController::class, 'index'])->name('themes.index');
        Route::post('/themes/{theme}/toggle', [\App\Http\Controllers\Admin\SuperAdmin\ThemeController::class, 'toggle'])->name('themes.toggle');

        // Branding & Settings
        Route::get('/settings', [\App\Http\Controllers\Admin\SuperAdmin\PlatformSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\Admin\SuperAdmin\PlatformSettingsController::class, 'update'])->name('settings.update');

        // Notifications
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SuperAdmin\SuperAdminNotificationController::class, 'index'])->name('index');
            Route::get('/poll', [\App\Http\Controllers\Admin\SuperAdmin\SuperAdminNotificationController::class, 'poll'])->name('poll');
            Route::post('/{id}/read', [\App\Http\Controllers\Admin\SuperAdmin\SuperAdminNotificationController::class, 'markAsRead'])->name('read');
            Route::post('/mark-all-read', [\App\Http\Controllers\Admin\SuperAdmin\SuperAdminNotificationController::class, 'markAllAsRead'])->name('read-all');
        });
    });
});

// Centralized dashboard redirection (Global)
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->hasRole('Super Admin')) {
        return redirect()->route('superadmin.hotels.index');
    }
    
    $hotel = $user->hotel_id ? \App\Models\Hotel::find($user->hotel_id) : null;
    $subdomain = $hotel ? $hotel->subdomain : null;
    
    if (!$subdomain) {
        return redirect('/'); // No tenant assigned
    }

    if ($user->hasRole('Accountant')) {
        return redirect()->route('admin.finance.dashboard', ['subdomain' => $subdomain]);
    }

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard', ['subdomain' => $subdomain]);
    }
    return redirect()->route('my-account', ['subdomain' => $subdomain]);
})->middleware(['auth'])->name('dashboard');

// ==========================================
// 2. ── PUBLIC PLATFORM DOMAIN ────────────
// ==========================================
Route::domain($appDomain)->group(function () {
    Route::get('/', function () {
        $hotels = \App\Models\Hotel::where('is_active', true)->get();
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)->orderBy('price_monthly')->get();
        return view('welcome_platform', compact('hotels', 'plans'));
    })->name('platform.home');
    
    // Platform Subscription (public checkout)
    Route::post('/subscribe/{plan}', [\App\Http\Controllers\PlatformSubscriptionController::class, 'subscribe'])->name('platform.subscribe')->middleware('auth');
    Route::get('/subscribe/success', [\App\Http\Controllers\PlatformSubscriptionController::class, 'success'])->name('platform.subscribe.success')->middleware('auth');
});

// ==========================================
// 3. ── TENANT SUBDOMAIN (HOTEL) ──────────
// ==========================================
Route::domain('{subdomain}.'.$appDomain)->middleware(['tenant'])->group(function () {
    
    // Front-End Paths
    Route::get('/', [FrontendController::class, 'index'])->name('home');
    Route::get('/about', [FrontendController::class, 'about'])->name('about');
    Route::get('/dining', [\App\Http\Controllers\RestaurantController::class, 'index'])->name('dining.index');
    Route::get('/dining/{restaurant:slug}', [\App\Http\Controllers\RestaurantController::class, 'show'])->name('dining.show');
    Route::get('/services', [FrontendController::class, 'services'])->name('services');
    Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
    Route::post('/contact', [FrontendController::class, 'storeContact'])->name('contact.store');
    Route::get('/rooms', [FrontendController::class, 'rooms'])->name('rooms.index');
    Route::get('/rooms/{room}', [FrontendController::class, 'roomShow'])->name('rooms.show');
    
    // Impersonation Login (SSO)
    Route::get('/impersonate-login', [\App\Http\Controllers\Admin\SuperAdmin\ImpersonationController::class, 'login'])->name('impersonate.login');

    Route::middleware('auth')->group(function () {
        Route::get('/booking/checkout', [BookingProcessController::class, 'checkout'])->name('booking.checkout');
        Route::post('/booking/checkout/validate-coupon', [BookingProcessController::class, 'validateCoupon'])->name('booking.checkout.validate-coupon');
        Route::post('/booking/store', [BookingProcessController::class, 'store'])->name('booking.store');
        Route::get('/booking/payment/{booking}', [BookingProcessController::class, 'payment'])->name('booking.payment');
        Route::post('/booking/payment/{booking}/initiate', [\App\Http\Controllers\PaymentProcessingController::class, 'initiate'])->name('booking.payment.initiate');
        Route::get('/booking/success/{booking}', [BookingProcessController::class, 'success'])->name('booking.success');
        Route::post('/booking/{booking}/request-cancellation', [BookingProcessController::class, 'requestCancellation'])->name('booking.request-cancellation');
        Route::get('/my-account', [BookingProcessController::class, 'myAccount'])->name('my-account');
        Route::get('/my-account', [BookingProcessController::class, 'myAccount'])->name('my-account');
        Route::post('/my-account/profile', [BookingProcessController::class, 'updateProfile'])->name('my-account.profile');
        Route::post('/my-account/checkin/{booking}', [BookingProcessController::class, 'selfCheckin'])->name('my-account.checkin');
        Route::get('/my-account/invoice/{booking}', [BookingProcessController::class, 'downloadInvoice'])->name('my-account.invoice');
    });

    // ── BRANCH SITES: /b/{branch-slug} ──────────────────────────────────
    // Task 1.2: Each branch gets its own independent guest site.
    // BranchResolverMiddleware injects the branch into the container.
    Route::prefix('b/{branch:slug}')
        ->middleware('branch')
        ->name('branch.')
        ->group(function () {
            Route::get('/', [FrontendController::class, 'index'])->name('home');
            Route::get('/rooms', [FrontendController::class, 'rooms'])->name('rooms.index');
            Route::get('/rooms/{room:slug}', [FrontendController::class, 'roomShow'])->name('rooms.show');

            Route::get('/about', [FrontendController::class, 'about'])->name('about');
            Route::get('/dining', [\App\Http\Controllers\RestaurantController::class, 'index'])->name('dining.index');
            Route::get('/dining/{restaurant:slug}', [\App\Http\Controllers\RestaurantController::class, 'show'])->name('dining.show');
            Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
            Route::post('/contact', [FrontendController::class, 'storeContact'])->name('contact.store');

            Route::middleware('auth')->group(function () {
                Route::get('/booking/checkout', [BookingProcessController::class, 'checkout'])->name('booking.checkout');
                Route::post('/booking/checkout/validate-coupon', [BookingProcessController::class, 'validateCoupon'])->name('booking.validate-coupon');
                Route::post('/booking/store', [BookingProcessController::class, 'store'])->name('booking.store');
                Route::get('/booking/payment/{booking}', [BookingProcessController::class, 'payment'])->name('booking.payment');
                Route::post('/booking/payment/{booking}/initiate', [\App\Http\Controllers\PaymentProcessingController::class, 'initiate'])->name('booking.payment.initiate');
                Route::get('/booking/success/{booking}', [BookingProcessController::class, 'success'])->name('booking.success');
                Route::get('/my-account', [BookingProcessController::class, 'myAccount'])->name('my-account');
            });

            // Self Check-in Kiosk (Phase 5.19)
            Route::get('/kiosk', [\App\Http\Controllers\KioskController::class, 'welcome'])->name('kiosk.welcome');
            Route::post('/kiosk/lookup', [\App\Http\Controllers\KioskController::class, 'lookup'])->name('kiosk.lookup');
            Route::get('/kiosk/confirm/{booking}', [\App\Http\Controllers\KioskController::class, 'confirm'])->name('kiosk.confirm');
            Route::post('/kiosk/checkin/{booking}', [\App\Http\Controllers\KioskController::class, 'checkin'])->name('kiosk.checkin');
            Route::get('/kiosk/done/{booking}', [\App\Http\Controllers\KioskController::class, 'done'])->name('kiosk.done');
        });
    
    // Hotel Admin Panel Paths
    Route::middleware(['auth', 'admin', 'subscribed', 'admin.branch_context'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/revenue/quick-action', [AdminDashboardController::class, 'handleQuickAction'])->name('revenue.quick-action');
        Route::get('/global-search', [\App\Http\Controllers\Admin\SearchController::class, 'globalSearch'])->name('global-search');
        Route::middleware('can:manage rooms')->group(function () {
            Route::resource('rooms', AdminRoomController::class);
            Route::delete('rooms/{room}/images/{image}', [AdminRoomController::class, 'destroyImage'])->name('rooms.images.destroy');
            Route::post('rooms/{room}/variants', [RoomVariantController::class, 'store'])->name('rooms.variants.store');
            Route::delete('variants/{variant}', [RoomVariantController::class, 'destroy'])->name('variants.destroy');
            Route::resource('upsells', \App\Http\Controllers\Admin\UpsellItemController::class)->except(['show']);
            Route::resource('pricing-rules', \App\Http\Controllers\Admin\PricingRuleController::class)->except(['show']);
            Route::get('pricing-rules/dashboard', [\App\Http\Controllers\Admin\PricingRuleController::class, 'dashboard'])->name('pricing-rules.dashboard');
            Route::post('pricing-rules/dashboard/refresh', [\App\Http\Controllers\Admin\PricingRuleController::class, 'runProjector'])->name('pricing-rules.dashboard.refresh');
        });
        Route::resource('branches', \App\Http\Controllers\Admin\BranchController::class);
        
        // Departmental Tasks
        Route::prefix('tasks')->name('tasks.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\DepartmentTaskController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\DepartmentTaskController::class, 'store'])->name('store');
            Route::patch('/{id}/status', [\App\Http\Controllers\Admin\DepartmentTaskController::class, 'updateStatus'])->name('update-status');
        });

        // Front Office Center (Operations Phase 3.5)
        Route::prefix('front-office')->name('front-office.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'dashboard'])->name('dashboard');
            Route::get('/arrivals', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'arrivals'])->name('arrivals');
            Route::get('/departures', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'departures'])->name('departures');
            Route::get('/in-house', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'inHouse'])->name('in-house');
            Route::get('/room-status', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'roomStatus'])->name('room-status');
            
            // Guest Messaging Hub
            Route::get('/messaging', [\App\Http\Controllers\Admin\FrontOffice\MessagingHubController::class, 'index'])->name('messaging.index');
            Route::post('/messaging/{session}/reply', [\App\Http\Controllers\Admin\FrontOffice\MessagingHubController::class, 'reply'])->name('messaging.reply');
            
            // Actions
            Route::post('/check-in/{booking}', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'checkIn'])->name('check-in');
            Route::post('/check-out/{booking}', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'checkOut'])->name('check-out');
            Route::patch('/room-status/{room}', [\App\Http\Controllers\Admin\FrontOfficeController::class, 'updateRoomStatus'])->name('room-status.update');
        });
        
        // Housekeeping
        Route::middleware('can:manage housekeeping')->group(function () {
            Route::get('housekeeping', [\App\Http\Controllers\Admin\HousekeepingController::class, 'index'])->name('housekeeping.index');
            Route::get('housekeeping/tasks', [\App\Http\Controllers\Admin\HousekeepingController::class, 'tasks'])->name('housekeeping.tasks');
            Route::patch('housekeeping/{room}', [\App\Http\Controllers\Admin\HousekeepingController::class, 'updateStatus'])->name('housekeeping.update');
            Route::post('housekeeping/{room}/assign', [\App\Http\Controllers\Admin\HousekeepingController::class, 'assignTask'])->name('housekeeping.assign');
            Route::post('housekeeping/lost-found', [\App\Http\Controllers\Admin\HousekeepingController::class, 'storeLostFound'])->name('housekeeping.lost-found.store');
        });
        
        // New Department Modules
        Route::prefix('maintenance')->name('maintenance.')->middleware('can:manage maintenance')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\MaintenanceController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\MaintenanceController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\MaintenanceController::class, 'store'])->name('store');
            Route::get('/{maintenance}', [\App\Http\Controllers\Admin\MaintenanceController::class, 'show'])->name('show');
            Route::patch('/{maintenance}/status', [\App\Http\Controllers\Admin\MaintenanceController::class, 'updateStatus'])->name('update-status');
        });

        Route::prefix('concierge')->name('concierge.')->middleware('can:manage concierge')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ConciergeController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\ConciergeController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\ConciergeController::class, 'store'])->name('store');
            Route::get('/{concierge}', [\App\Http\Controllers\Admin\ConciergeController::class, 'show'])->name('show');
            Route::patch('/{concierge}/status', [\App\Http\Controllers\Admin\ConciergeController::class, 'updateStatus'])->name('update-status');
        });

        Route::prefix('security')->name('security.')->middleware('can:manage security')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SecurityController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\SecurityController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\SecurityController::class, 'store'])->name('store');
            Route::get('/{security}', [\App\Http\Controllers\Admin\SecurityController::class, 'show'])->name('show');
            Route::patch('/{security}/status', [\App\Http\Controllers\Admin\SecurityController::class, 'updateStatus'])->name('update-status');
        });

        Route::prefix('spa')->name('spa.')->middleware('can:manage spa')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SpaController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\SpaController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\SpaController::class, 'store'])->name('store');
            Route::get('/{spa}', [\App\Http\Controllers\Admin\SpaController::class, 'show'])->name('show');
            Route::patch('/{spa}/status', [\App\Http\Controllers\Admin\SpaController::class, 'updateStatus'])->name('update-status');
        });

        Route::prefix('events')->name('events.')->middleware('can:manage events')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\EventController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\EventController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\EventController::class, 'store'])->name('store');
            Route::get('/{event}', [\App\Http\Controllers\Admin\EventController::class, 'show'])->name('show');
            Route::patch('/{event}/status', [\App\Http\Controllers\Admin\EventController::class, 'updateStatus'])->name('update-status');
        });

        Route::prefix('laundry')->name('laundry.')->middleware('can:manage laundry')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\LaundryController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\LaundryController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\LaundryController::class, 'store'])->name('store');
            Route::get('/create-batch', [\App\Http\Controllers\Admin\LaundryController::class, 'createBatch'])->name('create-batch');
            Route::post('/store-batch', [\App\Http\Controllers\Admin\LaundryController::class, 'storeBatch'])->name('store-batch');
            Route::get('/{laundry}', [\App\Http\Controllers\Admin\LaundryController::class, 'show'])->name('show');
            Route::patch('/{laundry}/status', [\App\Http\Controllers\Admin\LaundryController::class, 'updateStatus'])->name('update-status');
            Route::get('/linen/tracking', [\App\Http\Controllers\Admin\LaundryController::class, 'linenTracking'])->name('linen-tracking');
        });
        

        Route::get('subscription', fn() => redirect()->route('admin.billing.index'))->name('subscription.index');
        Route::get('subscription/success', [\App\Http\Controllers\Admin\SubscriptionController::class, 'success'])->name('subscription.success');
        
        // Appearance Settings
        Route::get('appearance', [\App\Http\Controllers\Admin\AppearanceController::class, 'index'])->name('appearance.index');
        Route::post('appearance', [\App\Http\Controllers\Admin\AppearanceController::class, 'update'])->name('appearance.update');

        Route::get('activity-log', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-log');
        
        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/calendar', [AdminBookingController::class, 'calendar'])->name('bookings.calendar');
        Route::get('bookings/create', [AdminBookingController::class, 'create'])->name('bookings.create');
        Route::post('bookings/store', [AdminBookingController::class, 'store'])->name('bookings.store');
        Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::get('bookings/{booking}/edit', [AdminBookingController::class, 'edit'])->name('bookings.edit');
        Route::put('bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
        Route::post('bookings/{booking}/charge', [AdminBookingController::class, 'postCharge'])->name('bookings.post-charge');
        Route::post('bookings/{booking}/documents', [AdminBookingController::class, 'uploadDocument'])->name('bookings.documents.upload');
        Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
        Route::get('bookings/{booking}/invoice', [\App\Http\Controllers\Admin\InvoiceController::class, 'download'])->name('bookings.invoice');
        Route::get('bookings/documents/{document}', [AdminBookingController::class, 'downloadDocument'])->name('bookings.documents.download');
        Route::patch('bookings/documents/{document}/verify', [AdminBookingController::class, 'verifyDocument'])->name('bookings.documents.verify');
        
        Route::resource('customers', AdminCustomerController::class)->only(['index', 'show']);
        
        // Channel Manager
        Route::prefix('channel-manager')->name('channel-manager.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ChannelManagerController::class, 'index'])->name('index');
            Route::post('/settings', [\App\Http\Controllers\Admin\ChannelManagerController::class, 'updateChannelSettings'])->name('settings.update');
            Route::post('/mappings', [\App\Http\Controllers\Admin\ChannelManagerController::class, 'storeMapping'])->name('mappings.store');
            Route::delete('/mappings/{mapping}', [\App\Http\Controllers\Admin\ChannelManagerController::class, 'destroyMapping'])->name('mappings.destroy');
        });

        // Integration Control Center (Sprint 4)
        Route::prefix('integrations')->name('integrations.')->group(function () {
            Route::get('/webhooks', [\App\Http\Controllers\Admin\Integration\WebhookDashboardController::class, 'index'])->name('webhooks.index');
            Route::get('/webhooks/{webhook}', [\App\Http\Controllers\Admin\Integration\WebhookDashboardController::class, 'show'])->name('webhooks.show');
            Route::post('/webhooks/{webhook}/retry', [\App\Http\Controllers\Admin\Integration\WebhookDashboardController::class, 'retry'])->name('webhooks.retry');
        });

        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
            Route::get('/poll', [\App\Http\Controllers\Admin\NotificationController::class, 'poll'])->name('poll');
            Route::post('/{id}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('read');
            Route::post('/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('read-all');
        });

        Route::prefix('finance')->name('finance.')->middleware('can:view finance reports')->group(function () {
            Route::get('dashboard', [\App\Http\Controllers\Admin\Finance\FinanceDashboardController::class, 'index'])->name('dashboard');
            Route::post('integrity-check', [\App\Http\Controllers\Admin\Finance\FinanceDashboardController::class, 'runIntegrityCheck'])->name('integrity-check');
            Route::get('export/pdf', [\App\Http\Controllers\Admin\Finance\FinanceDashboardController::class, 'exportPdf'])->name('export.pdf');
            Route::get('export/excel', [\App\Http\Controllers\Admin\Finance\FinanceDashboardController::class, 'exportExcel'])->name('export.excel');
            Route::resource('expenses', \App\Http\Controllers\Admin\Finance\ExpenseController::class)->middleware('can:manage finance')->except(['show']);
            
            // Core Accounting
            Route::get('chart-of-accounts', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'chartOfAccounts'])->name('chart-of-accounts');
            Route::post('chart-of-accounts', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'storeAccount'])->name('chart-of-accounts.store');
            Route::get('journal', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'journal'])->name('journal');
            
            // Night Audit
            Route::get('night-audit', [\App\Http\Controllers\Admin\Finance\NightAuditController::class, 'index'])->name('night-audit.index');
            Route::post('night-audit/run', [\App\Http\Controllers\Admin\Finance\NightAuditController::class, 'run'])->name('night-audit.run');

            Route::get('journal/create', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'createJournal'])->name('journal.create');
            Route::post('journal', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'storeJournal'])->name('journal.store');
            Route::get('ledger/{account}', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'ledger'])->name('ledger');

            // Reports
            Route::get('reports/pnl', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'profitAndLoss'])->name('reports.pnl');
            Route::get('reports/balance-sheet', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'balanceSheet'])->name('reports.balance-sheet');
            Route::get('reports/ar-aging', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'arAging'])->name('reports.ar-aging');
            Route::post('reports/ar-aging/{booking}/reminder', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'sendReminder'])->name('reports.ar-aging.reminder');
            Route::post('sync', [\App\Http\Controllers\Admin\Finance\AccountingController::class, 'syncWithOperations'])->name('sync');
        });

        // Marketing & CRM
        Route::prefix('marketing')->name('marketing.')->middleware('can:manage marketing')->group(function () {
            Route::resource('coupons', \App\Http\Controllers\Admin\Marketing\CouponController::class)->except(['show']);
            Route::post('coupons/{coupon}/toggle', [\App\Http\Controllers\Admin\Marketing\CouponController::class, 'toggle'])->name('coupons.toggle');
            
            Route::get('crm', [\App\Http\Controllers\Admin\Marketing\GuestCRMController::class, 'index'])->name('crm.index');
            Route::get('crm/{guest}', [\App\Http\Controllers\Admin\Marketing\GuestCRMController::class, 'show'])->name('crm.show');
        });

        // Business Intelligence & Analytics (Sprint 8)
        Route::prefix('analytics')->name('analytics.')->middleware('can:view analytics')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('index');
            Route::get('/export', [\App\Http\Controllers\Admin\AnalyticsController::class, 'export'])->name('export');
        });

        // OTA Channel Management (Sprint 9)
        Route::prefix('channels')->name('channels.')->middleware('can:manage ota channels')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\OTAChannelManagerController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\OTAChannelManagerController::class, 'store'])->name('store');
            Route::delete('/{connection}', [\App\Http\Controllers\Admin\OTAChannelManagerController::class, 'destroy'])->name('destroy');
            Route::post('/{connection}/sync', [\App\Http\Controllers\Admin\OTAChannelManagerController::class, 'manualSync'])->name('sync');
        });

        // Dynamic Pricing Rules handled above in can:manage rooms

        Route::get('payment-settings', [\App\Http\Controllers\Admin\PaymentGatewayController::class, 'index'])->name('payment-gateways.index');
        Route::put('payment-settings/{gateway}', [\App\Http\Controllers\Admin\PaymentGatewayController::class, 'update'])->name('payment-gateways.update');
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('settings/theme', [\App\Http\Controllers\Admin\ThemeController::class, 'index'])->name('settings.theme');
        Route::post('settings/theme', [\App\Http\Controllers\Admin\ThemeController::class, 'update'])->name('settings.theme.update');
        Route::get('my-hotel', [\App\Http\Controllers\Admin\MyHotelController::class, 'index'])->name('my-hotel.index');
        Route::put('my-hotel', [\App\Http\Controllers\Admin\MyHotelController::class, 'update'])->name('my-hotel.update');

        // Platform Support Tickets
        Route::prefix('support')->name('support.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\SupportTicketController::class, 'create'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Admin\SupportTicketController::class, 'store'])->name('store');
            Route::get('/{ticket}', [\App\Http\Controllers\Admin\SupportTicketController::class, 'show'])->name('show');
            Route::post('/{ticket}/reply', [\App\Http\Controllers\Admin\SupportTicketController::class, 'reply'])->name('reply');
        });


        // Knowledge Base (read-only for tenants)
        Route::get('help-center', [\App\Http\Controllers\Admin\KnowledgeBaseController::class, 'index'])->name('help-center.index');
        Route::get('help-center/{article}', [\App\Http\Controllers\Admin\KnowledgeBaseController::class, 'show'])->name('help-center.show');

        // HR Management
        Route::prefix('hr')->name('hr.')->middleware('can:view hr')->group(function () {
            Route::resource('departments', \App\Http\Controllers\Admin\HR\DepartmentController::class);
            Route::get('employees/export', [\App\Http\Controllers\Admin\HR\EmployeeController::class, 'export'])->name('employees.export');
            Route::resource('employees', \App\Http\Controllers\Admin\HR\EmployeeController::class);
            
            // Attendance
            Route::get('attendance/kiosk', [\App\Http\Controllers\Admin\HR\AttendanceController::class, 'kiosk'])->name('attendance.kiosk');
            Route::post('attendance/kiosk', [\App\Http\Controllers\Admin\HR\AttendanceController::class, 'processKiosk'])->name('attendance.kiosk.process');
            Route::resource('attendance', \App\Http\Controllers\Admin\HR\AttendanceController::class);
            Route::get('shifts/roster', [\App\Http\Controllers\Admin\HR\ShiftController::class, 'roster'])->name('shifts.roster');
            Route::get('shifts/history/{employee}', [\App\Http\Controllers\Admin\HR\ShiftController::class, 'employeeHistory'])->name('shifts.history');
            Route::delete('shifts/assignment/{employeeShift}', [\App\Http\Controllers\Admin\HR\ShiftController::class, 'destroyAssignment'])->name('shifts.assignment.destroy');
            Route::get('shifts/assign', [\App\Http\Controllers\Admin\HR\ShiftController::class, 'assign'])->name('shifts.assign');
            Route::post('shifts/assign', [\App\Http\Controllers\Admin\HR\ShiftController::class, 'processAssign'])->name('shifts.assign.process');
            Route::resource('shifts', \App\Http\Controllers\Admin\HR\ShiftController::class);

            // Leaves
            Route::resource('leaves', \App\Http\Controllers\Admin\HR\LeaveController::class)->parameters(['leaves' => 'leave']);
            Route::post('leaves/{leave}/approve', [\App\Http\Controllers\Admin\HR\LeaveController::class, 'approve'])->name('leaves.approve');
            Route::post('leaves/{leave}/reject', [\App\Http\Controllers\Admin\HR\LeaveController::class, 'reject'])->name('leaves.reject');

            // Payroll
            Route::get('payroll', [\App\Http\Controllers\Admin\HR\PayrollController::class, 'index'])->name('payroll.index');
            Route::post('payroll/generate', [\App\Http\Controllers\Admin\HR\PayrollController::class, 'generate'])->name('payroll.generate');
            Route::get('payroll/{payroll}', [\App\Http\Controllers\Admin\HR\PayrollController::class, 'show'])->name('payroll.show');
            Route::post('payroll/{payroll}/approve', [\App\Http\Controllers\Admin\HR\PayrollController::class, 'approve'])->name('payroll.approve');
            Route::get('payroll/{payroll}/slip', [\App\Http\Controllers\Admin\HR\PayrollController::class, 'downloadSlip'])->name('payroll.slip');

            // Performance
            Route::resource('performance', \App\Http\Controllers\Admin\HR\PerformanceController::class);

            // Reports
            Route::get('reports', [\App\Http\Controllers\Admin\HR\HRReportController::class, 'dashboard'])->name('reports.dashboard');
            Route::get('reports/attendance', [\App\Http\Controllers\Admin\HR\HRReportController::class, 'attendanceReport'])->name('reports.attendance');
            Route::get('reports/loyalty', [\App\Http\Controllers\Admin\LoyaltyReportController::class, 'index'])->name('reports.loyalty');
        });

        // Employee Portal (accessible by any employee)
        Route::prefix('my-hr')->name('hr.portal.')->group(function () {
            Route::get('/', [\App\Http\Controllers\HR\EmployeePortalController::class, 'index'])->name('index');
            Route::get('/attendance', [\App\Http\Controllers\HR\EmployeePortalController::class, 'attendance'])->name('attendance');
            Route::get('/payroll', [\App\Http\Controllers\HR\EmployeePortalController::class, 'payroll'])->name('payroll');
        });
        
        // Restaurant Management (TASK-204)
        Route::prefix('restaurant')->name('restaurant.')->middleware('can:manage kitchen')->group(function () {
            Route::resource('/', \App\Http\Controllers\Admin\RestaurantController::class)->names([
                'index' => 'index',
                'create' => 'create',
                'store' => 'store',
                'edit' => 'edit',
                'update' => 'update',
                'destroy' => 'destroy',
            ]);
            
            Route::get('{restaurant}/menu', [\App\Http\Controllers\Admin\MenuController::class, 'index'])->name('menu.index');
            Route::post('{restaurant}/menu/category', [\App\Http\Controllers\Admin\MenuController::class, 'storeCategory'])->name('menu.category.store');
            Route::post('menu/category/{category}/item', [\App\Http\Controllers\Admin\MenuController::class, 'storeItem'])->name('menu.item.store');
            Route::put('menu/item/{item}', [\App\Http\Controllers\Admin\MenuController::class, 'updateItem'])->name('menu.item.update');
            Route::delete('menu/item/{item}', [\App\Http\Controllers\Admin\MenuController::class, 'destroyItem'])->name('menu.item.destroy');

            Route::get('orders/kds', [\App\Http\Controllers\Admin\RestaurantOrderController::class, 'kds'])->name('orders.kds');
            Route::get('reports', [\App\Http\Controllers\Admin\RestaurantOrderController::class, 'reports'])->name('reports.index');
            Route::post('orders/{order}/status', [\App\Http\Controllers\Admin\RestaurantOrderController::class, 'updateStatus'])->name('orders.status.update');
            Route::resource('orders', \App\Http\Controllers\Admin\RestaurantOrderController::class);
        });

        // F&B Specific Pages (TASK-FB-DASHBOARD)
        Route::prefix('fb')->name('fb.')->group(function () {
            Route::get('/team', [\App\Http\Controllers\Admin\FB\FBController::class, 'team'])->name('team');
            Route::get('/inventory', [\App\Http\Controllers\Admin\FB\FBController::class, 'inventory'])->name('inventory');
            Route::get('/analytics', [\App\Http\Controllers\Admin\FB\FBController::class, 'analytics'])->name('analytics');
        });

        // Inventory & Supply Chain (TASK-205)
        Route::prefix('inventory')->name('inventory.')->middleware('can:manage inventory')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\InventoryController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\InventoryController::class, 'store'])->name('store');
            Route::get('/{inventory}/edit', [\App\Http\Controllers\Admin\InventoryController::class, 'edit'])->name('edit');
            Route::put('/{inventory}', [\App\Http\Controllers\Admin\InventoryController::class, 'update'])->name('update');
            Route::delete('/{inventory}', [\App\Http\Controllers\Admin\InventoryController::class, 'destroy'])->name('destroy');
            
            Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class);
            
            Route::post('purchase-orders/{purchase_order}/receive', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
            Route::resource('purchase-orders', \App\Http\Controllers\Admin\PurchaseOrderController::class);
        });

        // SaaS Billing (TASK-206)
        Route::prefix('billing')->name('billing.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\BillingController::class, 'index'])->name('index');
            Route::post('subscribe', [\App\Http\Controllers\Admin\BillingController::class, 'subscribe'])->name('subscribe');
            Route::post('cancel', [\App\Http\Controllers\Admin\BillingController::class, 'cancel'])->name('cancel');
        });

        // Privacy & GDPR
        Route::prefix('privacy')->name('privacy.')->group(function () {
            Route::get('/', [\App\Http\Controllers\PrivacyController::class, 'showPolicy'])->name('show');
            Route::get('/download', [\App\Http\Controllers\PrivacyController::class, 'downloadData'])->name('download');
        });
    });
    
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Platform Broadcast Dismissal
        Route::post('/broadcasts/{broadcast}/dismiss', function(\App\Models\PlatformBroadcast $broadcast) {
            $dismissed = session('dismissed_broadcasts', []);
            $dismissed[] = $broadcast->id;
            session(['dismissed_broadcasts' => array_unique($dismissed)]);
            return back();
        })->name('broadcasts.dismiss');
    });
    // PWA Dynamic Entry Point
    Route::get('/guest/portal', [GuestPortalController::class, 'portalRedirect'])->name('guest.portal.entry');

    // ==========================================
    // 4. ── GUEST PORTAL (TOKEN AUTH) ────────
    // ==========================================
    Route::prefix('guest/{token}')->middleware(['guest.auth'])->name('guest.')->group(function () {
        Route::get('/', [GuestPortalController::class, 'index'])->name('dashboard');
        Route::post('/checkin', [GuestPortalController::class, 'checkIn'])->name('checkin');
        Route::get('/menu', [GuestPortalController::class, 'menu'])->name('menu');
        Route::post('/request-service', [GuestPortalController::class, 'requestService'])->name('request-service');
        Route::post('/checkout', [GuestPortalController::class, 'checkout'])->name('checkout');

        // Chat
        Route::get('/chat/messages', [GuestChatController::class, 'getMessages'])->name('chat.messages');
        Route::post('/chat/send', [GuestChatController::class, 'sendMessage'])->name('chat.send');

        // Self Check-in (PWA Experience)
        Route::get('/checkin/{booking}', [\App\Http\Controllers\Guest\CheckInController::class, 'show'])->name('checkin.show');
        Route::post('/checkin/{booking}', [\App\Http\Controllers\Guest\CheckInController::class, 'submit'])->name('checkin.submit');
    });
});

// Authentication routes (accessible across all domains)
Route::get('/impersonate-login', [\App\Http\Controllers\SuperAdmin\ImpersonationController::class, 'loginViaToken'])->name('impersonate.login');
require __DIR__.'/auth.php';
