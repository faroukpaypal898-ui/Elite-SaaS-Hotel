<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LinenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hotelId = 1; // Assuming hotel ID 1
        
        $items = [
            // Linens
            ['name' => 'King Bed Sheet', 'category' => 'Linen', 'unit' => 'pcs', 'current_stock' => 50, 'dirty_stock' => 10, 'in_laundry_stock' => 15, 'in_rooms_stock' => 25],
            ['name' => 'Bath Towel', 'category' => 'Linen', 'unit' => 'pcs', 'current_stock' => 100, 'dirty_stock' => 20, 'in_laundry_stock' => 30, 'in_rooms_stock' => 50],
            
            // Staff Uniforms
            ['name' => 'Front Office Suit', 'category' => 'Uniform', 'unit' => 'set', 'current_stock' => 20, 'dirty_stock' => 5, 'in_laundry_stock' => 5, 'in_rooms_stock' => 30],
            ['name' => 'Housekeeping Tunic', 'category' => 'Uniform', 'unit' => 'pcs', 'current_stock' => 40, 'dirty_stock' => 15, 'in_laundry_stock' => 10, 'in_rooms_stock' => 45],
            ['name' => 'Chef Jacket', 'category' => 'Uniform', 'unit' => 'pcs', 'current_stock' => 15, 'dirty_stock' => 10, 'in_laundry_stock' => 15, 'in_rooms_stock' => 20],

            // Carpets & Furnishings
            ['name' => 'Lobby Rug (Large)', 'category' => 'Furnishing', 'unit' => 'pcs', 'current_stock' => 2, 'dirty_stock' => 1, 'in_laundry_stock' => 1, 'in_rooms_stock' => 5],
            ['name' => 'Blackout Curtains', 'category' => 'Furnishing', 'unit' => 'set', 'current_stock' => 10, 'dirty_stock' => 5, 'in_laundry_stock' => 10, 'in_rooms_stock' => 80],
        ];

        foreach ($items as $item) {
            \App\Models\InventoryItem::updateOrCreate(
                ['hotel_id' => $hotelId, 'name' => $item['name']],
                array_merge($item, [
                    'is_linen' => true,
                    'min_stock_level' => 20,
                    'last_purchase_price' => 15.00
                ])
            );
        }
    }
}
