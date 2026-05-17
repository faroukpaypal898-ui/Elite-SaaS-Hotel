<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Booking;
use App\Services\RefundService;
use Carbon\Carbon;

class RefundPolicyTest extends TestCase
{
    public function test_100_percent_refund_if_cancelled_before_48_hours()
    {
        $booking = new Booking();
        $booking->check_in = Carbon::now()->addDays(3)->format('Y-m-d'); // 72 hours
        $booking->total_amount = 500;

        $refundService = new RefundService();
        $result = $refundService->calculateRefund($booking);

        $this->assertEquals(100, $result['percentage']);
        $this->assertEquals(500, $result['amount']);
    }

    public function test_50_percent_refund_if_cancelled_between_24_and_48_hours()
    {
        $booking = new Booking();
        $booking->check_in = Carbon::now()->addHours(30)->format('Y-m-d H:i:s'); 
        $booking->total_amount = 500;

        $refundService = new RefundService();
        $result = $refundService->calculateRefund($booking);

        $this->assertEquals(50, $result['percentage']);
        $this->assertEquals(250, $result['amount']);
    }

    public function test_no_refund_if_cancelled_under_24_hours()
    {
        $booking = new Booking();
        $booking->check_in = Carbon::now()->addHours(12)->format('Y-m-d H:i:s');
        $booking->total_amount = 500;

        $refundService = new RefundService();
        $result = $refundService->calculateRefund($booking);

        $this->assertEquals(0, $result['percentage']);
        $this->assertEquals(0, $result['amount']);
    }
}
