<?php

namespace App\Console\Commands\OTA;

use App\Models\ChannelConnection;
use App\Services\OTA\ChannelManagerService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PullBookings extends Command
{
    protected $signature = 'ota:pull-bookings';
    protected $description = 'Fetch new reservations from all active OTA channels';

    public function handle(ChannelManagerService $service)
    {
        $this->info('Starting OTA booking sync...');

        $connections = ChannelConnection::where('is_active', true)->get();

        foreach ($connections as $connection) {
            $this->info("Syncing {$connection->channel} for Hotel #{$connection->hotel_id}...");
            
            try {
                $bookings = $service->fetchBookings($connection);
                
                if (!empty($bookings)) {
                    $this->info("Fetched " . count($bookings) . " bookings from {$connection->channel}");
                    // Logic to process/save bookings would go here
                    // e.g., $service->processIncomingReservations($bookings, $connection);
                }

            } catch (\Exception $e) {
                $this->error("Failed to sync {$connection->channel}: " . $e->getMessage());
                Log::error("OTA Sync Error: " . $e->getMessage());
            }
        }

        $this->info('Sync completed.');
    }
}
