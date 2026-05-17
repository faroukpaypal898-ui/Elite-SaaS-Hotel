<?php

namespace App\Services\OTA;

use App\Models\ChannelConnection;
use App\Models\Room;
use App\Services\OTA\Adapters\BookingComAdapter;
use App\Services\OTA\Adapters\ExpediaAdapter;
use App\Services\OTA\Contracts\OTAAdapterInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChannelManagerService
{
    /**
     * Resolve the correct OTA adapter for a given ChannelConnection.
     */
    public function resolveAdapter(ChannelConnection $connection): ?OTAAdapterInterface
    {
        $credentials = $connection->credentials ?? [];

        return match ($connection->channel) {
            'booking_com' => new BookingComAdapter(
                $connection->api_key,
                $credentials['property_id'] ?? ''
            ),
            'expedia' => new ExpediaAdapter(
                $connection->api_key,
                $credentials['partner_id'] ?? ''
            ),
            default => null,
        };
    }

    /**
     * Push availability to a single channel, with Circuit Breaker protection.
     */
    public function pushAvailability(ChannelConnection $connection, Room $room, Carbon $from, Carbon $to, int $quantity = 1): bool
    {
        if ($connection->isCircuitOpen()) {
            Log::warning("ChannelManager: Circuit OPEN for {$connection->channel} on Hotel #{$connection->hotel_id}. Skipping push.");
            return false;
        }

        $adapter = $this->resolveAdapter($connection);
        if (!$adapter) return false;

        try {
            $result = $adapter->pushAvailability($room, $from, $to, $quantity);

            if ($result) {
                $connection->recordSuccess();
                $connection->update(['last_sync_at' => now()]);
            } else {
                $connection->recordFailure();
            }

            return $result;
        } catch (Throwable $e) {
            $connection->recordFailure();
            Log::error("ChannelManager: pushAvailability exception on {$connection->channel}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Push rate update to a single channel, with Circuit Breaker protection.
     */
    public function pushRate(ChannelConnection $connection, Room $room, float $price, Carbon $from, Carbon $to): bool
    {
        if ($connection->isCircuitOpen()) {
            Log::warning("ChannelManager: Circuit OPEN for {$connection->channel}. Skipping rate push.");
            return false;
        }

        $adapter = $this->resolveAdapter($connection);
        if (!$adapter) return false;

        try {
            $result = $adapter->pushRate($room, $price, $from, $to);
            $result ? $connection->recordSuccess() : $connection->recordFailure();
            return $result;
        } catch (Throwable $e) {
            $connection->recordFailure();
            Log::error("ChannelManager: pushRate exception on {$connection->channel}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Pull bookings from a channel, with Circuit Breaker protection.
     */
    public function fetchBookings(ChannelConnection $connection, ?\DateTime $since = null): array
    {
        if ($connection->isCircuitOpen()) {
            Log::warning("ChannelManager: Circuit OPEN for {$connection->channel}. Skipping booking pull.");
            return [];
        }

        $adapter = $this->resolveAdapter($connection);
        if (!$adapter) return [];

        try {
            $bookings = $adapter->fetchBookings($since);
            $connection->recordSuccess();
            $connection->update(['last_sync_at' => now()]);
            return $bookings;
        } catch (Throwable $e) {
            $connection->recordFailure();
            Log::error("ChannelManager: fetchBookings exception on {$connection->channel}: " . $e->getMessage());
            return [];
        }
    }
}
