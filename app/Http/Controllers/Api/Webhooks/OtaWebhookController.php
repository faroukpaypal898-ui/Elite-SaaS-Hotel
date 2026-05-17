<?php

namespace App\Http\Controllers\Api\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\ChannelConnection;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * Receives incoming reservation webhooks from OTAs (Booking.com, Expedia)
 * and converts them into internal Booking records.
 *
 * Route: POST /webhooks/ota/{channel}  (no CSRF, no auth)
 */
class OtaWebhookController extends Controller
{
    public function handle(Request $request, string $channel)
    {
        Log::info("OTA Webhook received from: {$channel}", ['payload' => $request->all()]);

        return match ($channel) {
            'booking_com' => $this->handleBookingCom($request),
            'expedia'     => $this->handleExpedia($request),
            'airbnb'      => $this->handleAirbnb($request),
            default       => response()->json(['error' => 'Unknown OTA channel'], 400),
        };
    }

    /**
     * Parse Booking.com webhook payload and create/update a Booking.
     */
    private function handleBookingCom(Request $request)
    {
        $data = $request->all();

        // Find the hotel via property_id in ChannelConnection
        $propertyId = $data['hotel_id'] ?? $data['property_id'] ?? null;
        $connection = ChannelConnection::where('channel', 'booking_com')
            ->whereJsonContains('credentials->property_id', (string) $propertyId)
            ->first();

        if (!$connection) {
            Log::warning("OTA Webhook [booking_com]: No connection found for property_id={$propertyId}");
            return response()->json(['error' => 'Hotel not found'], 404);
        }

        $hotel       = Hotel::find($connection->hotel_id);
        $externalId  = $data['reservation_id'] ?? null;
        $guestName   = trim(($data['guest']['first_name'] ?? '') . ' ' . ($data['guest']['last_name'] ?? ''));
        $guestEmail  = $data['guest']['email'] ?? null;
        $checkIn     = $data['arrival_date'] ?? null;
        $checkOut    = $data['departure_date'] ?? null;
        $roomOtaId   = $data['room_id'] ?? null;
        $amount      = $data['total_price'] ?? 0;
        $status      = $data['status'] ?? 'confirmed';

        return $this->upsertBooking($hotel, $externalId, $channel = 'booking_com', $guestName, $guestEmail, $checkIn, $checkOut, $roomOtaId, $amount, $status);
    }

    /**
     * Parse Expedia webhook payload.
     */
    private function handleExpedia(Request $request)
    {
        $data        = $request->all();
        $partnerId   = $data['partner_id'] ?? null;
        $connection  = ChannelConnection::where('channel', 'expedia')
            ->whereJsonContains('credentials->partner_id', (string) $partnerId)
            ->first();

        if (!$connection) {
            Log::warning("OTA Webhook [expedia]: No connection found for partner_id={$partnerId}");
            return response()->json(['error' => 'Hotel not found'], 404);
        }

        $hotel       = Hotel::find($connection->hotel_id);
        $externalId  = $data['reservationId'] ?? null;
        $guestName   = $data['primaryGuest']['givenName'] . ' ' . ($data['primaryGuest']['surname'] ?? '');
        $guestEmail  = $data['primaryGuest']['email'] ?? null;
        $checkIn     = $data['checkIn'] ?? null;
        $checkOut    = $data['checkOut'] ?? null;
        $roomOtaId   = $data['roomId'] ?? null;
        $amount      = $data['amountAfterTax'] ?? 0;
        $status      = strtolower($data['status'] ?? 'confirmed');

        return $this->upsertBooking($hotel, $externalId, $channel = 'expedia', $guestName, $guestEmail, $checkIn, $checkOut, $roomOtaId, $amount, $status);
    }

    /**
     * Parse Airbnb webhook payload (basic support).
     */
    private function handleAirbnb(Request $request)
    {
        $data       = $request->input('reservation', []);
        $connection = ChannelConnection::where('channel', 'airbnb')
            ->where('hotel_id', $request->input('listing_id'))
            ->first();

        if (!$connection) {
            return response()->json(['error' => 'Hotel not found'], 404);
        }

        $hotel      = Hotel::find($connection->hotel_id);
        $externalId = $data['confirmation_code'] ?? null;
        $guestName  = $data['guest']['first_name'] . ' ' . ($data['guest']['last_name'] ?? '');
        $guestEmail = $data['guest']['email'] ?? null;
        $checkIn    = $data['start_date'] ?? null;
        $checkOut   = $data['end_date'] ?? null;
        $amount     = $data['expected_payout_amount'] ?? 0;
        $status     = $data['status'] ?? 'confirmed';

        return $this->upsertBooking($hotel, $externalId, 'airbnb', $guestName, $guestEmail, $checkIn, $checkOut, null, $amount, $status);
    }

    /**
     * Create or update a Booking from OTA data (idempotent via external_id).
     */
    private function upsertBooking(
        Hotel   $hotel,
        ?string $externalId,
        string  $source,
        string  $guestName,
        ?string $guestEmail,
        ?string $checkIn,
        ?string $checkOut,
        ?string $roomOtaId,
        float   $amount,
        string  $status
    ) {
        if (!$externalId || !$checkIn || !$checkOut) {
            Log::warning("OTA Webhook [{$source}]: Missing required fields.", compact('externalId', 'checkIn', 'checkOut'));
            return response()->json(['error' => 'Missing required reservation fields'], 422);
        }

        // Map status
        $internalStatus = match ($status) {
            'cancelled', 'canceled' => 'cancelled',
            'modified'              => 'confirmed',
            default                 => 'confirmed',
        };

        // Find a room variant — best-effort match on ota_room_id field or first available
        $variant = $roomOtaId
            ? RoomVariant::whereHas('room', fn($q) => $q->where('hotel_id', $hotel->id))
                         ->where('ota_room_id', $roomOtaId)->first()
            : null;

        $booking = Booking::updateOrCreate(
            ['external_booking_id' => $externalId, 'hotel_id' => $hotel->id],
            [
                'booking_number'    => 'OTA-' . strtoupper(Str::random(8)),
                'source'            => $source,
                'guest_name'        => $guestName,
                'guest_email'       => $guestEmail,
                'check_in'          => Carbon::parse($checkIn)->format('Y-m-d'),
                'check_out'         => Carbon::parse($checkOut)->format('Y-m-d'),
                'room_variant_id'   => $variant?->id,
                'total_price'       => $amount,
                'status'            => $internalStatus,
                'payment_status'    => 'paid',
                'payment_gateway'   => $source,
            ]
        );

        ActivityLog::create([
            'hotel_id'     => $hotel->id,
            'action'       => "ota_booking_{$internalStatus}",
            'properties'   => ['source' => $source, 'external_id' => $externalId, 'guest' => $guestName],
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
        ]);

        Log::info("OTA Webhook [{$source}]: Booking #{$booking->booking_number} upserted (status: {$internalStatus}).");

        return response()->json(['success' => true, 'booking_id' => $booking->id], 200);
    }
}
