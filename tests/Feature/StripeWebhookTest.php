<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\User;
use App\Models\PaymentGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;
use Mockery;

class StripeWebhookTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hotel = Hotel::factory()->create(['subdomain' => 'test-hotel']);

        $this->booking = Booking::factory()->create([
            'hotel_id'        => $this->hotel->id,
            'booking_number'  => 'ELITE-12345',
            'payment_status'  => 'pending',
            'status'          => 'pending',
            'total_amount'    => 500,
        ]);

        // Ensure accounting ledger accounts exist (required by AccountingService)
        \App\Models\Account::insert([
            ['hotel_id' => $this->hotel->id, 'code' => '1200', 'name' => 'Accounts Receivable', 'type' => 'asset', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['hotel_id' => $this->hotel->id, 'code' => '1010', 'name' => 'Bank',                'type' => 'asset', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Activate stripe gateway for this hotel
        PaymentGateway::withoutGlobalScopes()
            ->where('hotel_id', $this->hotel->id)
            ->where('name', 'stripe')
            ->update([
                'is_active'   => true,
                'credentials' => json_encode([
                    'secret_key'     => 'sk_test_dummy',
                    'webhook_secret' => 'whsec_dummy',
                ]),
            ]);
    }

    /**
     * VERIFIABLE SUCCESS CRITERION #5
     * Stripe webhook: confirmed payment → booking.status = confirmed
     */
    public function test_confirmed_payment_updates_booking_to_confirmed(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['hotel_id' => $this->hotel->id]);
        $this->seedRoles();
        $admin->assignRole('Hotel Admin');

        // Mock Stripe\Webhook::constructEvent to bypass signature verification
        $mockEvent = (object)[
            'type' => 'checkout.session.completed',
            'data' => (object)[
                'object' => (object)[
                    'id'             => 'cs_test_123',
                    'payment_intent' => 'pi_test_confirmed_001',
                    'amount_total'   => 50000,
                    'metadata'       => (object)['booking_number' => 'ELITE-12345'],
                ],
            ],
        ];

        $webhookMock = Mockery::mock('alias:Stripe\Webhook');
        $webhookMock->shouldReceive('constructEvent')->andReturn($mockEvent);

        $response = $this->withHeaders(['Stripe-Signature' => 'dummy_sig'])
            ->postJson(route('webhooks.stripe', ['hotel' => $this->hotel->id]), []);

        $response->assertStatus(200);

        $this->booking->refresh();
        $this->assertEquals('paid', $this->booking->payment_status);
        $this->assertEquals('confirmed', $this->booking->status);
        $this->assertEquals('pi_test_confirmed_001', $this->booking->payment_intent_id);

        Notification::assertSentTo($admin, \App\Notifications\PaymentReceivedNotification::class);
    }

    /**
     * VERIFIABLE SUCCESS CRITERION #6
     * Stripe webhook: failed payment → booking.status = payment_failed, room stays available
     */
    public function test_failed_payment_marks_booking_as_payment_failed(): void
    {
        Notification::fake();

        $mockEvent = (object)[
            'type' => 'payment_intent.payment_failed',
            'data' => (object)[
                'object' => (object)[
                    'id'       => 'pi_test_failed_001',
                    'metadata' => (object)['booking_number' => 'ELITE-12345'],
                ],
            ],
        ];

        $webhookMock = Mockery::mock('alias:Stripe\Webhook');
        $webhookMock->shouldReceive('constructEvent')->andReturn($mockEvent);

        $response = $this->withHeaders(['Stripe-Signature' => 'dummy_sig'])
            ->postJson(route('webhooks.stripe', ['hotel' => $this->hotel->id]), []);

        $response->assertStatus(200);

        $this->booking->refresh();
        $this->assertEquals('payment_failed', $this->booking->payment_status);
        $this->assertEquals('cancelled', $this->booking->status);

        // Room must still be available (inventory was never consumed)
        $variant = $this->booking->roomVariant;
        if ($variant) {
            $this->assertGreaterThan(0, $variant->total_inventory);
        }
    }

    /**
     * Invalid signature must return 400 — no state change.
     */
    public function test_invalid_signature_returns_400_and_does_not_change_booking(): void
    {
        // Real Stripe\Webhook throws SignatureVerificationException on bad sig
        $webhookMock = Mockery::mock('alias:Stripe\Webhook');
        $webhookMock->shouldReceive('constructEvent')
            ->andThrow(new \Stripe\Exception\SignatureVerificationException('Bad sig', null));

        $response = $this->withHeaders(['Stripe-Signature' => 'bad_sig'])
            ->postJson(route('webhooks.stripe', ['hotel' => $this->hotel->id]), []);

        $response->assertStatus(400);

        $this->booking->refresh();
        $this->assertEquals('pending', $this->booking->payment_status); // unchanged
    }
}
