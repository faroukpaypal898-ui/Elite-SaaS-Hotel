<?php

namespace App\Handlers\Webhooks;

use App\Models\Webhook;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Log;
use Throwable;

class StripeSaaSWebhookHandler
{
    /**
     * Handle the mapped logic for a Stripe SaaS webhook.
     */
    public function handle(Webhook $webhook): void
    {
        $payload = $webhook->payload;
        $hotelId = $webhook->hotel_id;
        $eventType = $webhook->event_type;

        try {
            match ($eventType) {
                'checkout.session.completed' => $this->handleCheckoutCompleted($payload, $hotelId),
                'customer.subscription.deleted' => $this->handleSubscriptionDeleted($payload, $hotelId),
                'customer.subscription.updated' => $this->handleSubscriptionUpdated($payload, $hotelId),
                'invoice.payment_succeeded' => $this->handlePaymentSucceeded($payload, $hotelId),
                'invoice.payment_failed' => $this->handlePaymentFailed($payload, $hotelId),
                default => Log::info("Unhandled Stripe event: {$eventType}"),
            };

        } catch (Throwable $e) {
            Log::error("Error handling Stripe SaaS webhook: " . $e->getMessage());
            throw $e;
        }
    }

    protected function handleCheckoutCompleted(array $payload, ?int $hotelId): void
    {
        $session = $payload['data']['object'];
        $stripeCustomerId = $session['customer'] ?? null;
        $stripeSubscriptionId = $session['subscription'] ?? null;
        $metadata = $session['metadata'] ?? [];

        $targetHotelId = $metadata['hotel_id'] ?? null;
        $planId = $metadata['plan_id'] ?? 1;
        $userId = $metadata['user_id'] ?? null;
        $type = $metadata['type'] ?? 'new';

        $plan = SubscriptionPlan::find($planId);

        if ($type === 'upgrade' && $targetHotelId) {
            $hotel = \App\Models\Hotel::find($targetHotelId);
            if ($hotel) {
                $hotel->update([
                    'subscription_plan_id' => $plan ? $plan->id : 1,
                    'subscription_status' => 'active'
                ]);
            }
        } else {
            $hotelName = $metadata['hotel_name'] ?? 'New Hotel';
            $subdomain = $metadata['subdomain'] ?? uniqid('hotel-');

            // Provision new Hotel
            $hotel = \App\Models\Hotel::firstOrCreate(
                ['subdomain' => $subdomain],
                [
                    'name' => $hotelName,
                    'slug' => \Illuminate\Support\Str::slug($hotelName),
                    'subscription_plan_id' => $plan ? $plan->id : 1,
                    'subscription_status' => 'active',
                    'is_active' => true,
                    'currency' => 'USD'
                ]
            );

            // Seed default settings for the new tenant
            \App\Models\Setting::seedForHotel($hotel->id);
        }

        if (!$hotel) return;

        // Link user if needed
        if ($userId) {
            $user = \App\Models\User::find($userId);
            if ($user) {
                $user->update(['hotel_id' => $hotel->id]);
                if (!$user->hasRole('Hotel Admin')) {
                    $user->assignRole('Hotel Admin');
                }
            }
        }

        // Update/Create Subscription record
        Subscription::updateOrCreate(
            ['hotel_id' => $hotel->id],
            [
                'subscription_plan_id' => $plan ? $plan->id : 1,
                'stripe_customer_id' => $stripeCustomerId,
                'stripe_subscription_id' => $stripeSubscriptionId,
                'status' => 'active',
                'current_period_end' => now()->addMonth(), 
            ]
        );

        // Generate Automated Invoice for Super Admin Billing
        try {
            $billingService = new \App\Services\BillingService();
            $user = $user ?? \App\Models\User::find($userId) ?? \App\Models\User::where('hotel_id', $hotel->id)->first();
            if ($user) {
                $billingService->generateInvoice($hotel, $plan, $user);
            }
        } catch (Throwable $e) {
            Log::error("Failed to generate invoice in webhook: " . $e->getMessage());
        }

        Log::info("SaaS Subscription " . ($type == 'upgrade' ? 'upgraded' : 'provisioned') . " for Hotel #{$hotel->id}.");
    }

    protected function handleSubscriptionDeleted(array $payload, int $hotelId): void
    {
        $subscription = Subscription::where('hotel_id', $hotelId)->first();
        if ($subscription) {
            $subscription->update(['status' => 'canceled']);
            Log::info("SaaS Subscription canceled for Hotel #{$hotelId}.");
        }
    }

    protected function handleSubscriptionUpdated(array $payload, int $hotelId): void
    {
        $stripeSubscription = $payload['data']['object'];
        $subscription = Subscription::where('hotel_id', $hotelId)->first();
        
        if ($subscription) {
            $subscription->update([
                'status' => $stripeSubscription['status'],
                'current_period_end' => \Carbon\Carbon::createFromTimestamp($stripeSubscription['current_period_end']),
                'cancel_at_period_end' => $stripeSubscription['cancel_at_period_end'],
            ]);
            Log::info("SaaS Subscription updated for Hotel #{$hotelId}.");
        }
    }

    protected function handlePaymentSucceeded(array $payload, int $hotelId): void
    {
        $subscription = Subscription::where('hotel_id', $hotelId)->first();
        if ($subscription) {
            $subscription->update(['status' => 'active']);
            Log::info("SaaS Payment succeeded for Hotel #{$hotelId}. Subscription active.");
        }
    }

    protected function handlePaymentFailed(array $payload, int $hotelId): void
    {
        $subscription = Subscription::where('hotel_id', $hotelId)->first();
        if ($subscription) {
            $subscription->update(['status' => 'past_due']);
            Log::warning("SaaS Payment failed for Hotel #{$hotelId}. Subscription set to past_due.");
        }
    }
}
