<?php

namespace App\Http\Controllers\Api\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Integrations\WebhookDispatcherService;
use App\Jobs\ProcessStripeWebhook;

class StripeSaaSWebhookController extends Controller
{
    public function handle(Request $request, WebhookDispatcherService $dispatcher): JsonResponse
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        $stripeGateway = \App\Models\PaymentGateway::withoutGlobalScope('tenant')
            ->whereNull('hotel_id')
            ->where('name', 'stripe')
            ->first();

        $webhookSecret = $stripeGateway->credentials['webhook_secret'] ?? env('STRIPE_WEBHOOK_SECRET');

        try {
            // Verify signature if secret is provided, otherwise fallback to unverified (for local testing without secret)
            if ($webhookSecret) {
                \Stripe\Stripe::setApiKey($stripeGateway->credentials['secret_key'] ?? env('STRIPE_SECRET'));
                $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
                $data = json_decode($payload, true);
                $eventType = $event->type;
                $referenceId = $event->id;
            } else {
                $data = $request->all();
                $eventType = $request->input('type');
                $referenceId = $request->input('id');
            }
        } catch (\Exception $e) {
            \Log::error('Stripe SaaS Webhook signature failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // 2. Offload to background job for processing
        $webhook = $dispatcher->dispatch(
            'stripe_saas',
            $eventType,
            $data,
            $referenceId,
            null, // hotel_id is null for global SaaS events
            ProcessStripeWebhook::class
        );

        if (!$webhook) {
            return response()->json(['error' => 'Webhook dispatch failed'], 500);
        }

        return response()->json([
            'message' => 'Stripe event accepted and queued',
            'webhook_id' => $webhook->id
        ], 202);
    }
}
