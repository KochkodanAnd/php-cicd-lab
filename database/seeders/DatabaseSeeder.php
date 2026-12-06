<?php

namespace Database\Seeders;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::factory()->count(10)->create();

        $categories = Category::factory()->count(5)->create();

        foreach ($categories as $category) {
            $products = StockItem::factory()->count(8)->create([
                'category_id' => $category->id,
            ]);

            foreach ($products as $product) {
                $product->suppliers()->attach(
                    $suppliers->random(2)->pluck('id')->all()
                );
            }
        }
    }
}
