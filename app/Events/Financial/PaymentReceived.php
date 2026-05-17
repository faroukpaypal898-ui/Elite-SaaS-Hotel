<?php

declare(strict_types=1);

namespace App\Events\Financial;

use App\Events\TenantAwareEvent;
use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;

/**
 * Fired when a payment is received (Stripe/PayPal webhook or manual).
 *
 * Listeners:
 *   - PostCashEntry (accounting: DR Cash, CR A/R)
 *   - UpdateBookingPaymentStatus (update booking.paid_amount + payment_status)
 *   - SendPaymentReceipt (notification to guest)
 */
class PaymentReceived extends TenantAwareEvent
{
    use InteractsWithSockets;

    public function __construct(
        public readonly Booking $booking,
        public readonly int     $amountInCents,
        public readonly string  $method,
        public readonly ?string $transactionId = null,
    ) {
        parent::__construct();
    }
}
