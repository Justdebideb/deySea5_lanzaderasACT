<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    private static array $categories = [
        'Electronics', 'Office Supplies', 'Furniture',
        'Machinery', 'Raw Materials', 'Packaging',
        'Safety Equipment', 'Tools', 'Chemicals', 'Apparel',
    ];

    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'name'        => $this->faker->words(3, true),
            'sku'         => strtoupper($this->faker->unique()->bothify('??-####-??')),
            'description' => $this->faker->paragraph(),
            'price'       => $this->faker->randomFloat(2, 5, 5000),
            'category'    => $this->faker->randomElement(self::$categories),
        ];
    }
}
