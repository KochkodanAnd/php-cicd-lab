<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockItemFactory extends Factory
{
    protected $model = StockItem::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'sku' => fake()->unique()->regexify('[A-Z]{3}-[0-9]{4}'),
            'title' => fake()->words(3, true),
            'price' => fake()->randomFloat(2, 10, 5000),
            'quantity' => fake()->numberBetween(0, 100),
            'location_zone' => fake()->randomElement(['A1', 'B2', 'C1', 'D1']),
            'is_active' => true,
        ];
    }
}
