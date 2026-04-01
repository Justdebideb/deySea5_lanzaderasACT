<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 suppliers
        $suppliers = Supplier::factory(5)->create();

        // For each supplier, create 4–8 products each with one inventory record
        foreach ($suppliers as $supplier) {
            $products = Product::factory(rand(4, 8))
                ->for($supplier)
                ->create();

            foreach ($products as $product) {
                Inventory::factory()->for($product)->create();
            }
        }

        $this->command->info('✅ Seeded: 5 suppliers, ~30 products, ~30 inventory records.');
    }
}
