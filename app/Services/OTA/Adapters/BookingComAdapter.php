<?php

namespace App\Services\OTA\Adapters;

use App\Models\Room;
use App\Services\OTA\Contracts\OTAAdapterInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BookingComAdapter implements OTAAdapterInterface
{
    protected string $apiKey;
    protected string $propertyId;
    protected string $baseUrl = 'https://distribution-xml.booking.com/2.0/json';

    public function __construct(string $apiKey, string $propertyId)
    {
        $this->apiKey     = $apiKey;
        $this->propertyId = $propertyId;
    }

    public function getChannelName(): string { return 'booking_com'; }

    /**
     * Push availability (allotment) for a room.
     */
    public function pushAvailability(Room $room, Carbon $from, Carbon $to, int $quantity): bool
    {
        // Find the channel_room_id for this room
        $mapping = $room->channelMappings()->where('channel_connection_id', '!=', null)->first();
        if (!$mapping) {
            Log::warning("BookingCom: No mapping found for Room #{$room->id}");
            return false;
        }

        $response = Http::withBasicAuth($this->propertyId, $this->apiKey)
            ->post("{$this->baseUrl}/availabilityUpdate", [
                'property_id' => $this->propertyId,
                'rooms' => [[
                    'room_id'    => $mapping->channel_room_id,
                    'from'       => $from->toDateString(),
                    'to'         => $to->toDateString(),
                    'available'  => $quantity,
                ]],
            ]);

        if ($response->successful()) {
            return true;
        }

        Log::error("BookingCom: Availability push failed for Room #{$room->id}: " . $response->body());
        return false;
    }

    /**
     * Push rate for a room.
     */
    public function pushRate(Room $room, float $price, Carbon $from, Carbon $to): bool
    {
        $mapping = $room->channelMappings()->first();
        if (!$mapping) return false;

        $response = Http::withBasicAuth($this->propertyId, $this->apiKey)
            ->post("{$this->baseUrl}/priceUpdate", [
                'property_id' => $this->propertyId,
                'rooms' => [[
                    'room_id'  => $mapping->channel_room_id,
                    'from'     => $from->toDateString(),
                    'to'       => $to->toDateString(),
                    'price'    => $price,
                    'currency' => 'USD',
                ]],
            ]);

        return $response->successful();
    }

    /**
     * Fetch bookings from Booking.com since a given datetime.
     */
    public function fetchBookings(?\DateTime $since = null): array
    {
        $params = ['property_id' => $this->propertyId];
        if ($since) {
            $params['last_change'] = $since->format('Y-m-d\TH:i:s');
        }

        $response = Http::withBasicAuth($this->propertyId, $this->apiKey)
            ->get("{$this->baseUrl}/reservations", $params);

        if (!$response->successful()) {
            Log::error("BookingCom: Failed to fetch bookings: " . $response->body());
            return [];
        }

        return $response->json('reservations', []);
    }
}
