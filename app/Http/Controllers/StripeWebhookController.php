<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use App\Models\PaymentGateway;
use App\Services\AccountingService;
use Stripe\Stripe;
use Stripe\Webhook;

/**
 * Handle incoming webhooks from Stripe.
 *
 * This is a public endpoint, but security is ensured via Stripe signature verification.
 */
class StripeWebhookController extends Controller
{
    public function handle(Request $request, $hotelId, AccountingService $accounting)
    {
        try {
            $hotel = \App\Models\Hotel::findOrFail($hotelId);
            
            $gateway = PaymentGateway::withoutGlobalScopes()
                ->where('hotel_id', $hotel->id)
                ->where('name', 'stripe')
                ->first();
            
            if (!$gateway || empty($gateway->credentials['webhook_secret'])) {
                Log::warning('Stripe webhook: No active gateway or secret for hotel', ['hotel' => $hotelId]);
                return response('Webhook secret not configured', 500);
            }

            $payload   = $request->getContent();
            $sigHeader = $request->header('Stripe-Signature');

            Stripe::setApiKey($gateway->credentials['secret_key']);
            $event = Webhook::constructEvent($payload, $sigHeader, $gateway->credentials['webhook_secret']);

            switch ($event->type) {
                case 'checkout.session.completed':
                    $this->handleCheckoutCompleted($event->data->object, $accounting);
                    break;
                case 'payment_intent.payment_failed':
                    $this->handlePaymentFailed($event->data->object);
                    break;
                case 'charge.refunded':
                    $this->handleChargeRefunded($event->data->object);
                    break;
            }

            return response('OK', 200);
        } catch (\Exception $e) {
            Log::error('Stripe Webhook Error: ' . $e->getMessage());
            return response('Webhook Error', 400);
        }
    }

    private function handleCheckoutCompleted(object $session, AccountingService $accounting): void
    {
        $paymentIntentId = $session->payment_intent ?? null;
        $bookingNumber   = $session->metadata->booking_number ?? null;

        $booking = Booking::withoutGlobalScopes()->where('booking_number', $bookingNumber)->first();

        if (!$booking) {
            Log::warning('Stripe webhook: booking not found', ['booking_number' => $bookingNumber]);
            return;
        }

        if ($booking->payment_status === 'paid') {
            return;
        }

        $booking->update([
            'payment_status'   => 'paid',
            'status'           => 'confirmed',
            'payment_intent_id' => $paymentIntentId,
            'payment_gateway'  => 'stripe',
        ]);

        $accounting->recordPayment($booking, 'bank');

        \App\Models\ActivityLog::create([
            'hotel_id' => $booking->hotel_id,
            'action' => 'stripe_payment_succeeded',
            'properties' => ['booking_number' => $booking->booking_number, 'amount' => $session->amount_total ?? 0],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $admins = \App\Models\User::role(['Super Admin', 'Hotel Admin'])->get();
        if ($admins->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\PaymentReceivedNotification($booking));
        }
    }

    private function handlePaymentFailed(object $paymentIntent): void
    {
        $booking = Booking::withoutGlobalScopes()->where('payment_intent_id', $paymentIntent->id)->first();
        if ($booking) {
            $booking->update(['payment_status' => 'failed']);
            Log::warning('Stripe webhook: payment failed', ['booking' => $booking->booking_number]);
        }
    }

    private function handleChargeRefunded(object $charge): void
    {
        $paymentIntentId = $charge->payment_intent;
        $booking = Booking::withoutGlobalScopes()->where('payment_intent_id', $paymentIntentId)->first();
        if ($booking) {
            $booking->update(['payment_status' => 'refunded']);
            Log::info('Stripe webhook: charge refunded', ['booking' => $booking->booking_number]);
        }
    }
}
