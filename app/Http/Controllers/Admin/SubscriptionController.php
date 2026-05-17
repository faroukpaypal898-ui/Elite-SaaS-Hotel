<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\PaymentGateway;
use App\Models\Hotel;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $hotel = app('tenant');
        $plans = SubscriptionPlan::where('is_active', true)->get();
        $currentPlan = $hotel->subscriptionPlan;
        
        // Find platform gateways for subscriptions (Only real processors)
        $gateways = PaymentGateway::withoutGlobalScopes()
            ->whereNull('hotel_id')
            ->whereIn('name', ['stripe', 'paypal'])
            ->where('is_active', true)
            ->get();

        return view('admin.subscription.index', compact('hotel', 'plans', 'currentPlan', 'gateways'));
    }

    public function checkout(Request $request, SubscriptionPlan $plan)
    {
        $hotel = auth()->user()->hotel;
        $gatewayName = $request->gateway;
        $interval = $request->interval ?? 'monthly';
        $price = $interval == 'yearly' ? $plan->price_yearly : $plan->price_monthly;

        if ($price <= 0) {
            // Free plan upgrade
            $hotel->update([
                'subscription_plan_id' => $plan->id,
                'subscription_status' => 'active'
            ]);

            \App\Models\ActivityLog::log('plan_upgraded_free', $hotel, [
                'plan' => $plan->name
            ], $hotel->id);

            return redirect()->route('admin.subscription.index')->with('success', 'Plan upgraded to ' . $plan->name . ' successfully!');
        }

        // Handle Payment Gateways (Currently only Stripe is fully implemented for subscriptions)
        $platformGateway = PaymentGateway::withoutGlobalScopes()
            ->whereNull('hotel_id')
            ->whereIn('name', ['stripe', 'paypal'])
            ->where('name', $gatewayName)
            ->where('is_active', true)
            ->first();

        if (!$platformGateway || $gatewayName !== 'stripe') {
            return redirect()->back()->with('error', 'Selected payment gateway is currently not configured for subscriptions.');
        }

        // --- REAL STRIPE INTEGRATION ---
        $stripeSecret = $platformGateway->credentials['secret_key'] ?? env('STRIPE_SECRET');
        \Stripe\Stripe::setApiKey($stripeSecret);

        try {
            $checkout_session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($hotel->currency ?? 'usd'),
                        'product_data' => [
                            'name' => $plan->name . ' Plan Upgrade - ' . $hotel->name,
                        ],
                        'unit_amount' => $price * 100, // Stripe expects cents
                        'recurring' => ['interval' => $interval == 'yearly' ? 'year' : 'month'],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => route('admin.subscription.success') . '?plan=' . $plan->id . '&gateway=stripe&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('admin.subscription.index'),
                'metadata' => [
                    'hotel_id' => $hotel->id,
                    'plan_id' => $plan->id,
                    'user_id' => auth()->id(),
                    'type' => 'upgrade'
                ],
                'customer_email' => auth()->user()->email,
            ]);

            return redirect()->away($checkout_session->url);

        } catch (\Exception $e) {
            \Log::error('Stripe Checkout Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to initiate payment: ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $plan = SubscriptionPlan::find($request->plan);
        $sessionId = $request->query('session_id');

        if ($sessionId) {
            try {
                $platformGateway = PaymentGateway::withoutGlobalScopes()
                    ->whereNull('hotel_id')
                    ->where('name', 'stripe')
                    ->first();

                $stripeSecret = $platformGateway->credentials['secret_key'] ?? env('STRIPE_SECRET');
                \Stripe\Stripe::setApiKey($stripeSecret);
                
                $session = \Stripe\Checkout\Session::retrieve($sessionId);

                if ($session->payment_status === 'paid') {
                    $hotel = auth()->user()->hotel;
                    
                    // Fallback update in case webhook is slow
                    if ($hotel->subscription_plan_id != $plan->id) {
                        $hotel->update([
                            'subscription_plan_id' => $plan->id,
                            'subscription_status' => 'active'
                        ]);

                        // Update Subscription record
                        \App\Models\Subscription::updateOrCreate(
                            ['hotel_id' => $hotel->id],
                            [
                                'subscription_plan_id' => $plan->id,
                                'stripe_customer_id' => $session->customer,
                                'stripe_subscription_id' => $session->subscription,
                                'status' => 'active',
                                'current_period_end' => now()->addMonth(),
                            ]
                        );

                        // Generate Invoice for Super Admin
                        try {
                            $billingService = new \App\Services\BillingService();
                            $billingService->generateInvoice($hotel, $plan, auth()->user());
                        } catch (\Exception $e) {
                            \Log::error('Invoice Generation Fallback Error: ' . $e->getMessage());
                        }

                        \App\Models\ActivityLog::log('plan_upgraded_confirmed', $hotel, [
                            'plan' => $plan->name,
                            'session_id' => $sessionId
                        ], $hotel->id);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Success Verification Error: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.billing.index')->with('success', 'Plan upgraded to ' . $plan->name . ' successfully!');
    }
}
