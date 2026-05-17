<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use App\Models\Hotel;
use Illuminate\Support\Str;

class PlatformSubscriptionController extends Controller
{
    public function subscribe(Request $request, SubscriptionPlan $plan)
    {
        $request->validate([
            'hotel_name' => 'required|string|max:255',
            'subdomain' => 'required|string|max:255|unique:hotels,subdomain',
        ]);

        $user = auth()->user();

        if ($user->hotel_id) {
             return redirect()->route('dashboard')->with('error', 'You already have a hotel. Please upgrade from your dashboard.');
        }

        $stripeGateway = \App\Models\PaymentGateway::withoutGlobalScope('tenant')
            ->whereNull('hotel_id')
            ->where('name', 'stripe')
            ->first();

        $stripeSecret = $stripeGateway->credentials['secret_key'] ?? env('STRIPE_SECRET');
        
        \Stripe\Stripe::setApiKey($stripeSecret);

        $checkout_session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $plan->name . ' Subscription',
                    ],
                    'unit_amount' => $plan->price_monthly * 100, // Stripe expects cents
                    'recurring' => ['interval' => 'month'],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => route('platform.subscribe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url()->previous(),
            'metadata' => [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'hotel_name' => $request->input('hotel_name'),
                'subdomain' => $request->input('subdomain'),
            ],
            'customer_email' => $user->email,
        ]);

        return redirect()->away($checkout_session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('dashboard')->with('error', 'Invalid session.');
        }

        try {
            $stripeGateway = \App\Models\PaymentGateway::withoutGlobalScope('tenant')
                ->whereNull('hotel_id')
                ->where('name', 'stripe')
                ->first();

            $stripeSecret = $stripeGateway->credentials['secret_key'] ?? env('STRIPE_SECRET');
            
            \Stripe\Stripe::setApiKey($stripeSecret);
            $session = \Stripe\Checkout\Session::retrieve($sessionId);

            if ($session->payment_status !== 'paid') {
                return redirect()->route('dashboard')->with('error', 'Payment not completed.');
            }

            // FALLBACK: If webhook hasn't created the hotel yet (common in local dev), do it now.
            $metadata = $session->metadata;
            $subdomain = $metadata->subdomain;
            
            $hotel = Hotel::withoutGlobalScope('tenant')->where('subdomain', $subdomain)->first();
            
            if (!$hotel) {
                $plan = SubscriptionPlan::find($metadata->plan_id ?? 1);
                $hotelName = $metadata->hotel_name ?? 'New Hotel';

                $hotel = Hotel::create([
                    'name' => $hotelName,
                    'subdomain' => $subdomain,
                    'slug' => \Illuminate\Support\Str::slug($hotelName),
                    'email' => $user->email,
                    'phone' => $user->whatsapp_phone,
                    'subscription_plan_id' => $plan ? $plan->id : 1,
                    'subscription_status' => 'active',
                    'is_active' => true,
                    'currency' => 'USD'
                ]);

                // Link user and assign role
                $user = auth()->user();
                $user->update(['hotel_id' => $hotel->id]);
                if (!$user->hasRole('Hotel Admin')) {
                    $user->assignRole('Hotel Admin');
                }

                // Create initial subscription record
                \App\Models\Subscription::updateOrCreate(
                    ['hotel_id' => $hotel->id],
                    [
                        'subscription_plan_id' => $plan ? $plan->id : 1,
                        'stripe_customer_id' => $session->customer,
                        'stripe_subscription_id' => $session->subscription,
                        'status' => 'active',
                        'current_period_end' => now()->addMonth(),
                    ]
                );
            }

            $planName = $hotel->plan->name ?? 'Your Selected Plan';
            return view('platform.subscription_success', compact('planName', 'hotel'));

        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Error verifying payment: ' . $e->getMessage());
        }
    }
}
