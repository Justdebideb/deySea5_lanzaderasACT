<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    private static array $locations = [
        'Warehouse A - Shelf 1', 'Warehouse A - Shelf 2',
        'Warehouse B - Bin 3',  'Warehouse B - Bin 7',
        'Cold Storage - Row 2', 'Outdoor Yard - Section C',
        'Mezzanine - Level 2',  'Ground Floor - Bay 4',
    ];

    public function definition(): array
    {
        $qty = $this->faker->numberBetween(0, 500);

        return [
            'product_id'        => Product::factory(),
            'quantity'          => $qty,
            'reorder_level'     => $this->faker->numberBetween(10, 50),
            'location'          => $this->faker->randomElement(self::$locations),
            'last_restocked_at' => $qty > 0
                ? $this->faker->dateTimeBetween('-6 months', 'now')
                : null,
        ];
    }
}
