<?php

namespace App\Listeners;

use App\Models\PricingRule;
use App\Models\ChannelConnection;
use App\Services\OTA\ChannelManagerService;
use App\Services\PricingEngine;
use App\Models\RoomVariant;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * Listens for PricingRule saved/updated events and pushes
 * new rates to all active OTA channel connections.
 */
class SyncRateToOTA implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'ota-sync';
    public int $tries = 3;
    public int $backoff = 60;

    public function handle($event): void
    {
        // $event may carry a PricingRule model (from Observer or manual dispatch)
        $rule = $event->rule ?? null;
        if (!$rule instanceof PricingRule) {
            return;
        }

        $hotelId     = $rule->hotel_id;
        $connections = ChannelConnection::where('hotel_id', $hotelId)
            ->where('is_active', true)
            ->get();

        if ($connections->isEmpty()) {
            return;
        }

        $engine   = app(PricingEngine::class);
        $service  = app(ChannelManagerService::class);
        $variants = RoomVariant::whereHas('room', fn($q) => $q->where('hotel_id', $hotelId)->where('status', 1))->get();

        $from = Carbon::today();
        $to   = Carbon::today()->addDays(14);

        foreach ($variants as $variant) {
            $result = $engine->calculate($variant, $from->format('Y-m-d'), $to->format('Y-m-d'));
            $avgRate = $result['nights'] > 0 ? $result['final_total'] / $result['nights'] : $variant->price;

            foreach ($connections as $connection) {
                $pushed = $service->pushRate($connection, $variant->room, $avgRate, $from, $to);
                Log::info("OTA rate sync to {$connection->channel} Hotel #{$hotelId}: " . ($pushed ? 'OK' : 'FAILED'));
            }
        }
    }
}
