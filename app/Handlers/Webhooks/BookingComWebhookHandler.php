<?php

namespace App\Handlers\Webhooks;

use App\Models\Webhook;
use App\Models\Booking;
use App\Models\RoomVariant;
use App\Notifications\NewBookingAlert;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookingComWebhookHandler
{
    /**
     * Handle the mapped logic for a Booking.com webhook.
     *
     * @param Webhook $webhook
     * @return void
     */
    public function handle(Webhook $webhook): void
    {
        $payload = $webhook->payload;
        $hotelId = $webhook->hotel_id;

        try {
            // 1. Map Data (Simplified example)
            $bookingNumber = $payload['reservation_id'];
            $status = $payload['status']; // created, modified, cancelled

            if ($status === 'cancelled') {
                $this->handleCancellation($bookingNumber, $hotelId);
                return;
            }

            // 2. Find/Sync Room Variant
            // In reality, this would use a mapping table between Booking.com RoomID and local VariantID
            $variant = RoomVariant::where('hotel_id', $hotelId)->first(); 

            if (!$variant) {
                throw new \Exception("No matching Room Variant found for Hotel {$hotelId}");
            }

            // 3. Create or Update Booking
            $booking = Booking::updateOrCreate(
                ['booking_number' => $bookingNumber, 'hotel_id' => $hotelId],
                [
                    'branch_id' => $variant->room->branch_id ?? null,
                    'user_id' => null, // Typically an external booking has no local user yet
                    'room_variant_id' => $variant->id,
                    'check_in' => $payload['checkin_date'] ?? now()->toDateString(),
                    'check_out' => $payload['checkout_date'] ?? now()->addDay()->toDateString(),
                    'total_amount' => $payload['total_price'] ?? 0,
                    'base_amount' => $payload['total_price'] ?? 0,
                    'currency_code' => $payload['currency'] ?? 'USD',
                    'exchange_rate' => 1,
                    'status' => 'confirmed',
                    'payment_status' => 'pending',
                ]
            );

            // 4. Trigger Real-Time Notifications (Sprint 2 Logic)
            $admins = User::role('admin')->where('hotel_id', $hotelId)->get();
            Notification::send($admins, new NewBookingAlert([
                'title' => 'New Booking.com Reservation',
                'message' => "Booking #{$bookingNumber} received for {$variant->name}.",
                'action_url' => route('admin.bookings.index')
            ]));

            Log::info("Successfully processed Booking.com webhook for reservation {$bookingNumber}");

        } catch (Throwable $e) {
            Log::error("Error handling Booking.com webhook logic: " . $e->getMessage());
            throw $e;
        }
    }

    protected function handleCancellation(string $bookingNumber, int $hotelId): void
    {
        Booking::where('booking_number', $bookingNumber)
            ->where('hotel_id', $hotelId)
            ->update(['status' => 'cancelled']);
            
        Log::info("Cancelled booking {$bookingNumber} via webhook.");
    }
}
