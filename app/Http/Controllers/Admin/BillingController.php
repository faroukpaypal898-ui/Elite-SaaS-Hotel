<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\PaymentGateway;

class BillingController extends Controller
{
    public function index()
    {
        $hotel = app('tenant');

        // Load latest subscription with plan
        $subscription = Subscription::with('plan')
            ->where('hotel_id', $hotel->id)
            ->latest()
            ->first();

        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price_monthly')->get();

        // Determine active plan ID — prefer subscription record, fall back to hotel column
        $activePlanId = $subscription?->subscription_plan_id ?? $hotel->subscription_plan_id;

        // Build invoice history from past subscriptions
        $invoices = Subscription::with('plan')
            ->where('hotel_id', $hotel->id)
            ->latest()
            ->get();

        // Find platform gateways (stripe/paypal without hotel_id = platform level)
        $gateways = PaymentGateway::withoutGlobalScopes()
            ->whereNull('hotel_id')
            ->whereIn('name', ['stripe', 'paypal'])
            ->where('is_active', true)
            ->get();

        return view('admin.billing.index', compact(
            'hotel', 'subscription', 'plans', 'activePlanId', 'invoices', 'gateways'
        ));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id'        => 'required|exists:subscription_plans,id',
            'payment_method' => 'nullable|string',
        ]);

        $hotel = app('tenant');
        $plan  = SubscriptionPlan::findOrFail($request->plan_id);

        if ($request->payment_method) {
            // Full Stripe flow
            $saasService = app(\App\Services\SaaSService::class);
            $saasService->createSubscription($hotel, $plan, $request->payment_method);
        } else {
            // Demo / free-plan activation — deactivate old active subs first
            Subscription::where('hotel_id', $hotel->id)
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            Subscription::create([
                'hotel_id'             => $hotel->id,
                'subscription_plan_id' => $plan->id,
                'status'               => 'active',
                'current_period_end'   => now()->addMonth(),
                'cancel_at_period_end' => false,
            ]);

            $hotel->update([
                'subscription_plan_id' => $plan->id,
                'subscription_status'  => 'active',
            ]);
        }

        return redirect()->route('admin.billing.index')->with('success', 'Subscription to ' . $plan->name . ' activated successfully!');
    }

    public function cancel()
    {
        $hotel        = app('tenant');
        $subscription = Subscription::where('hotel_id', $hotel->id)->where('status', 'active')->first();

        if (!$subscription) {
            return back()->with('error', 'No active subscription found.');
        }

        if ($subscription->stripe_subscription_id && !str_starts_with($subscription->stripe_subscription_id, 'sub_mock_') && !str_starts_with($subscription->stripe_subscription_id, 'sub_demo')) {
            $saasService = app(\App\Services\SaaSService::class);
            $saasService->cancelSubscription($subscription);
        } else {
            // Demo mode: just mark as cancelled
            $subscription->update([
                'status'               => 'canceled',
                'cancel_at_period_end' => true,
            ]);
            $hotel->update(['subscription_status' => 'canceled']);
        }

        return back()->with('success', 'Subscription cancelled. You retain access until the end of the billing period.');
    }
}
