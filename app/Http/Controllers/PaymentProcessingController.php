<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaymentProcessingController extends Controller
{
    public function initiate(Request $request, Booking $booking)
    {
        $request->validate([
            'gateway' => 'required|string|exists:payment_gateways,name'
        ]);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $gateway = PaymentGateway::where('name', $request->gateway)->first();

        if (!$gateway->is_active) {
            return back()->with('error', 'This payment method is currently unavailable.');
        }

        // Map Visa, Mastercard, and Amex to the Stripe processing logic
        $stripeGateways = ['stripe', 'visa', 'mastercard', 'amex'];
        
        if (in_array($gateway->name, $stripeGateways)) {
            // We use the 'stripe' gateway configuration for all card networks
            $stripeConfig = PaymentGateway::where('name', 'stripe')->first();
            return $this->processStripe($booking, $stripeConfig);
        }

        if ($gateway->name === 'paypal') {
            return $this->processPayPal($booking, $gateway);
        }

        // Add more gateways here (Authorize.Net, Square, etc.)

        return back()->with('error', 'Gateway integration not yet completed.');
    }

    private function processStripe(Booking $booking, PaymentGateway $gateway)
    {
        $credentials = $gateway->credentials;
        if (empty($credentials['secret_key'])) {
            return back()->with('error', 'Stripe is not configured properly.');
        }

        Stripe::setApiKey($credentials['secret_key']);

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => strtolower($booking->currency_code ?? 'usd'),
                    'product_data' => [
                        'name' => 'Hotel Booking #' . $booking->booking_number,
                    ],
                    'unit_amount' => (int) round($booking->total_amount * 100),
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            // ✅ Pass booking_number in metadata so the webhook can find the booking
            'metadata'    => [
                'booking_number' => $booking->booking_number,
                'booking_id'     => $booking->id,
            ],
            'success_url' => route('booking.success', $booking->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('booking.payment', $booking->id),
        ]);

        // ✅ Persist the PaymentIntent ID immediately for webhook idempotency
        $booking->update(['payment_intent_id' => $session->payment_intent]);

        return redirect($session->url);
    }

    private function processPayPal(Booking $booking, PaymentGateway $gateway)
    {
        $credentials = $gateway->credentials;
        if (empty($credentials['client_id']) || empty($credentials['client_secret'])) {
            return back()->with('error', 'PayPal is not configured properly.');
        }

        $config = [
            'mode'    => $gateway->environment ?? 'sandbox',
            'sandbox' => [
                'client_id'     => $credentials['client_id'],
                'client_secret' => $credentials['client_secret'],
                'app_id'        => 'APP-80W284485P519543T',
            ],
            'live' => [
                'client_id'     => $credentials['client_id'],
                'client_secret' => $credentials['client_secret'],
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

        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'application_context' => [
                'return_url' => route('booking.success', $booking->id),
                'cancel_url' => route('booking.payment', $booking->id),
            ],
            'purchase_units' => [
                [
                    // ✅ Pass booking_number as custom_id for webhook matching
                    'custom_id'   => $booking->booking_number,
                    'description' => 'Hotel Booking #' . $booking->booking_number,
                    'amount'      => [
                        'currency_code' => 'USD',
                        'value'         => number_format($booking->total_amount, 2, '.', ''),
                    ],
                ],
            ],
        ]);

        if (isset($response['id']) && $response['id'] !== null) {
            // ✅ Persist the PayPal Order ID immediately for webhook idempotency
            $booking->update(['payment_intent_id' => $response['id']]);

            foreach ($response['links'] as $links) {
                if ($links['rel'] === 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            return back()->with('error', 'Something went wrong with PayPal.');
        }

        return back()->with('error', $response['message'] ?? 'Something went wrong with PayPal.');
    }
}
