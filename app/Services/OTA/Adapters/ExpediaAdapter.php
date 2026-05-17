<?php

namespace App\Services\OTA\Adapters;

use App\Models\Room;
use App\Services\OTA\Contracts\OTAAdapterInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpediaAdapter implements OTAAdapterInterface
{
    protected string $apiKey;
    protected string $partnerId;
    protected string $baseUrl = 'https://services.expediapartnercentral.com/products/v2';

    public function __construct(string $apiKey, string $partnerId)
    {
        $this->apiKey    = $apiKey;
        $this->partnerId = $partnerId;
    }

    public function getChannelName(): string { return 'expedia'; }

    public function pushAvailability(Room $room, Carbon $from, Carbon $to, int $quantity): bool
    {
        $mapping = $room->channelMappings()->first();
        if (!$mapping) {
            Log::warning("Expedia: No mapping found for Room #{$room->id}");
            return false;
        }

        $response = Http::withToken($this->apiKey)
            ->put("{$this->baseUrl}/availability/{$this->partnerId}/{$mapping->channel_room_id}", [
                'startDate'    => $from->toDateString(),
                'endDate'      => $to->toDateString(),
                'unitQuantity' => $quantity,
            ]);

        if ($response->successful()) {
            return true;
        }

        Log::error("Expedia: Availability push failed for Room #{$room->id}: " . $response->body());
        return false;
    }

    public function pushRate(Room $room, float $price, Carbon $from, Carbon $to): bool
    {
        $mapping = $room->channelMappings()->first();
        if (!$mapping) return false;

        $response = Http::withToken($this->apiKey)
            ->put("{$this->baseUrl}/rates/{$this->partnerId}/{$mapping->channel_room_id}", [
                'startDate' => $from->toDateString(),
                'endDate'   => $to->toDateString(),
                'baseRate'  => $price,
                'currency'  => 'USD',
            ]);

        return $response->successful();
    }

    public function fetchBookings(?\DateTime $since = null): array
    {
        $params = ['partnerId' => $this->partnerId];
        if ($since) {
            $params['updateDateTimeStart'] = $since->format('Y-m-d\TH:i:s\Z');
        }

        $response = Http::withToken($this->apiKey)
            ->get("{$this->baseUrl}/bookings", $params);

        if (!$response->successful()) {
            Log::error("Expedia: Failed to fetch bookings: " . $response->body());
            return [];
        }

        return $response->json('bookings', []);
    }
}
