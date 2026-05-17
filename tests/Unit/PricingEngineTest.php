<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Hotel;
use App\Models\PricingRule;
use App\Models\Room;
use App\Models\RoomVariant;
use App\Models\UpsellItem;
use App\Services\PricingEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingEngineTest extends TestCase
{
    use RefreshDatabase;

    private PricingEngine $engine;
    private Hotel $hotel;
    private RoomVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->engine = new PricingEngine();
        $this->hotel = Hotel::factory()->create();
        $room = Room::factory()->create(['hotel_id' => $this->hotel->id]);

        $this->variant = RoomVariant::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_id'  => $room->id,
            'price'    => 20000, // $200.00 base rate in cents
        ]);
    }

    public function test_base_price_with_no_rules_applied(): void
    {
        $result = $this->engine->calculate($this->variant, '2026-06-10', '2026-06-13'); // 3 nights

        $this->assertEquals(3, $result['nights']);
        $this->assertEquals(60000, $result['original_total']);
        $this->assertEquals(60000, $result['final_total']);
        $this->assertFalse($result['has_adjustments']);
    }

    public function test_seasonal_percentage_rule_increases_price(): void
    {
        PricingRule::create([
            'hotel_id'        => $this->hotel->id,
            'name'            => 'Summer Peak',
            'type'            => 'season',
            'adjustment_type' => 'percentage',
            'adjustment_value'=> 20, // +20%
            'start_date'      => '2026-06-01',
            'end_date'        => '2026-06-30',
            'is_active'       => true,
            'priority'        => 10,
        ]);

        $result = $this->engine->calculate($this->variant, '2026-06-10', '2026-06-12'); // 2 nights

        // Each night: 20000 + 20% = 24000; total = 48000
        $this->assertEquals(48000, $result['final_total']);
        $this->assertTrue($result['has_adjustments']);
    }

    public function test_seasonal_fixed_rule_adds_flat_amount(): void
    {
        PricingRule::create([
            'hotel_id'        => $this->hotel->id,
            'name'            => 'Event Surcharge',
            'type'            => 'special_event',
            'adjustment_type' => 'fixed',
            'adjustment_value'=> 5000, // +$50.00
            'start_date'      => '2026-07-01',
            'end_date'        => '2026-07-05',
            'is_active'       => true,
            'priority'        => 10,
        ]);

        $result = $this->engine->calculate($this->variant, '2026-07-02', '2026-07-04'); // 2 nights

        // 2 × (20000 + 5000) = 50000
        $this->assertEquals(50000, $result['final_total']);
    }

    public function test_weekend_rule_only_applies_to_weekend_nights(): void
    {
        PricingRule::create([
            'hotel_id'        => $this->hotel->id,
            'name'            => 'Weekend Premium',
            'type'            => 'weekend',
            'adjustment_type' => 'percentage',
            'adjustment_value'=> 25, // +25%
            'is_active'       => true,
            'priority'        => 5,
        ]);

        // 2026-06-05 = Friday night + Saturday night + Sunday night
        $result = $this->engine->calculate($this->variant, '2026-06-05', '2026-06-08');

        // Fri: 20000, Sat: 25000, Sun: 25000 → total 70000
        $this->assertEquals(70000, $result['final_total']);
    }

    public function test_manual_override_takes_strict_precedence_over_seasonal_rule(): void
    {
        PricingRule::create([
            'hotel_id'        => $this->hotel->id,
            'name'            => 'Summer Peak',
            'type'            => 'season',
            'adjustment_type' => 'percentage',
            'adjustment_value'=> 50, // +50%
            'start_date'      => '2026-08-01',
            'end_date'        => '2026-08-31',
            'is_active'       => true,
            'priority'        => 10,
        ]);

        PricingRule::create([
            'hotel_id'        => $this->hotel->id,
            'name'            => 'Flash Sale Override',
            'type'            => 'manual_override',
            'adjustment_type' => 'fixed',
            'adjustment_value'=> 15000, // Hard-set to $150.00
            'start_date'      => '2026-08-10',
            'end_date'        => '2026-08-12',
            'is_active'       => true,
            'priority'        => 99,
        ]);

        $result = $this->engine->calculate($this->variant, '2026-08-10', '2026-08-12');

        // Override: 15000 × 2 = 30000
        $this->assertEquals(30000, $result['final_total']);
    }

    public function test_upsell_per_night_pricing(): void
    {
        $upsell = UpsellItem::create([
            'hotel_id'     => $this->hotel->id,
            'name'         => 'Breakfast',
            'price'        => 3000,
            'pricing_type' => 'per_night',
            'is_active'    => true,
        ]);

        // 2 guests × 3 nights × 3000 = 18000
        $total = $this->engine->calculateUpsellPrice($upsell, 2, 3);
        $this->assertEquals(18000, $total);
    }

    public function test_upsell_once_pricing_ignores_nights(): void
    {
        $upsell = UpsellItem::create([
            'hotel_id'     => $this->hotel->id,
            'name'         => 'Airport Transfer',
            'price'        => 8000,
            'pricing_type' => 'once',
            'is_active'    => true,
        ]);

        // 1 transfer = 8000
        $total = $this->engine->calculateUpsellPrice($upsell, 1, 5);
        $this->assertEquals(8000, $total);
    }

    public function test_same_day_checkin_checkout_counts_as_one_night(): void
    {
        $result = $this->engine->calculate($this->variant, '2026-06-10', '2026-06-10');

        $this->assertEquals(1, $result['nights']);
        $this->assertEquals(20000, $result['final_total']);
    }

    public function test_inactive_rule_is_not_applied(): void
    {
        PricingRule::create([
            'hotel_id'        => $this->hotel->id,
            'name'            => 'Disabled Rule',
            'type'            => 'season',
            'adjustment_type' => 'percentage',
            'adjustment_value'=> 50,
            'start_date'      => '2026-06-01',
            'end_date'        => '2026-06-30',
            'is_active'       => false,
            'priority'        => 10,
        ]);

        $result = $this->engine->calculate($this->variant, '2026-06-15', '2026-06-17');

        $this->assertEquals(40000, $result['final_total']);
    }
}
