<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaymentGateway;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

/**
 * PayPal Webhook Handler
 *
 * Receives server-to-server PAYMENT.CAPTURE.COMPLETED events from PayPal.
 * Uses PayPal's webhook verification API to confirm authenticity.
 *
 * Route: POST /webhooks/paypal  (no CSRF, no auth)
 */
class PayPalWebhookController extends Controller
{
    public function handle(Request $request, AccountingService $accounting)
    {
        $gateway = PaymentGateway::where('name', 'paypal')->first();

        if (!$gateway || empty($gateway->credentials['client_id'])) {
            Log::warning('PayPal webhook received but gateway not configured.');
            return response('Gateway not configured', 500);
        }

        $payload   = $request->all();
        $eventType = $payload['event_type'] ?? null;

        // ✅ Step 1: Verify webhook with PayPal's API
        if (!$this->verifyPayPalWebhook($request, $gateway)) {
            Log::warning('PayPal webhook verification failed.', ['headers' => $request->headers->all()]);
            return response('Webhook verification failed', 400);
        }

        // ✅ Step 2: Handle relevant events
        match ($eventType) {
            'PAYMENT.CAPTURE.COMPLETED' => $this->handleCaptureCompleted($payload, $accounting),
            'PAYMENT.CAPTURE.DENIED'    => $this->handleCaptureDenied($payload),
            default                     => null,
        };

        return response('OK', 200);
    }

    /**
     * Verify PayPal webhook using their verification API.
     * Docs: https://developer.paypal.com/api/rest/webhooks/
     */
    private function verifyPayPalWebhook(Request $request, PaymentGateway $gateway): bool
    {
        // In sandbox/dev without a webhook_id configured, trust the request
        // (not recommended for production)
        $webhookId = $gateway->credentials['webhook_id'] ?? null;
        if (!$webhookId) {
            Log::warning('PayPal webhook_id not set — skipping verification (not safe for production).');
            return true;
        }

        try {
            $config = [
                'mode'    => $gateway->environment ?? 'sandbox',
                'sandbox' => [
                    'client_id'     => $gateway->credentials['client_id'],
                    'client_secret' => $gateway->credentials['client_secret'],
                    'app_id'        => 'APP-80W284485P519543T',
                ],
                'live' => [
                    'client_id'     => $gateway->credentials['client_id'],
                    'client_secret' => $gateway->credentials['client_secret'],
                    'app_id'        => '',
                ],
                'payment_action' => 'Sale',
                'currency'       => 'USD',
                'notify_url'     => '',
                'locale'         => 'en_US',
                'validate_ssl'   => true,
            ];

            $provider = new PayPalClient($config);
            $provider->getAccessToken();

            $verifyPayload = [
                'transmission_id'   => $request->header('PayPal-Transmission-Id'),
                'transmission_time' => $request->header('PayPal-Transmission-Time'),
                'cert_url'          => $request->header('PayPal-Cert-Url'),
                'auth_algo'         => $request->header('PayPal-Auth-Algo'),
                'transmission_sig'  => $request->header('PayPal-Transmission-Sig'),
                'webhook_id'        => $webhookId,
                'webhook_event'     => $request->all(),
            ];

            $response = $provider->verifyWebHook($verifyPayload);
            return ($response['verification_status'] ?? '') === 'SUCCESS';
        } catch (\Exception $e) {
            Log::error('PayPal webhook verification exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Payment captured → mark booking as paid.
     */
    private function handleCaptureCompleted(array $payload, AccountingService $accounting): void
    {
        $orderId         = $payload['resource']['supplementary_data']['related_ids']['order_id']
                           ?? $payload['resource']['id']
                           ?? null;
        $captureId       = $payload['resource']['id'] ?? null;

        // We store the PayPal Order ID as payment_intent_id when creating the order
        $booking = Booking::where('payment_intent_id', $orderId)->first();

        if (!$booking) {
            // Fallback: try custom_id if set in purchase_units
            $customId = $payload['resource']['custom_id'] ?? null;
            if ($customId) {
                $booking = Booking::where('booking_number', $customId)->first();
            }
        }

        if (!$booking) {
            Log::warning('PayPal webhook: no matching booking found.', ['order_id' => $orderId]);
            return;
        }

        // ✅ Idempotency: already paid
        if ($booking->payment_status === 'paid') {
            Log::info('PayPal webhook: booking already paid, skipping.', ['booking' => $booking->booking_number]);
            return;
        }

        $booking->update([
            'payment_status'    => 'paid',
            'status'            => 'confirmed',
            'payment_intent_id' => $orderId,
            'payment_gateway'   => 'paypal',
        ]);

        $accounting->recordPayment($booking, 'bank');

        Log::info('PayPal webhook: booking confirmed.', ['booking' => $booking->booking_number]);

        $admins = \App\Models\User::role(['Super Admin', 'Hotel Admin'])->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\PaymentReceivedNotification($booking));
    }

    /**
     * Payment denied → flag the booking.
     */
    private function handleCaptureDenied(array $payload): void
    {
        $orderId = $payload['resource']['id'] ?? null;
        if ($orderId) {
            Booking::where('payment_intent_id', $orderId)
                   ->update(['payment_status' => 'failed']);
        }
    }
}
