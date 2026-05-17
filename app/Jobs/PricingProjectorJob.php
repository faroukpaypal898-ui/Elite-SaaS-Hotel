<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use App\Models\RoomVariant;
use App\Models\ProjectedPrice;
use App\Models\Hotel;
use App\Services\PricingEngine;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PricingProjectorJob implements ShouldQueue
{
    use Queueable;

    protected ?int $hotelId;

    public function __construct(?int $hotelId = null)
    {
        $this->hotelId = $hotelId;
    }

    public function handle(PricingEngine $engine): void
    {
        $hotels = $this->hotelId ? Hotel::where('id', $this->hotelId)->get() : Hotel::where('is_active', true)->get();

        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(30);

        foreach ($hotels as $hotel) {
            $variants = RoomVariant::whereHas('room', function($q) use ($hotel) {
                $q->where('hotel_id', $hotel->id)->where('status', 1);
            })->get();

            foreach ($variants as $variant) {
                $result = $engine->calculate($variant, $startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

                foreach ($result['breakdown'] as $day) {
                    ProjectedPrice::updateOrCreate(
                        [
                            'hotel_id' => $hotel->id,
                            'room_variant_id' => $variant->id,
                            'date' => $day['date']
                        ],
                        [
                            'base_price' => $day['base'],
                            'projected_price' => $day['final'],
                            'rules_applied' => $day['rules']
                        ]
                    );
                }
            }
            Log::info("PricingProjectorJob completed for Hotel #{$hotel->id}");
        }
    }
}
