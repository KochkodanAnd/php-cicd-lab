<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_products_with_relations(): void
    {
        $category = Category::factory()->create([
            'name' => 'Networking',
        ]);

        $product = StockItem::factory()->create([
            'category_id' => $category->id,
            'title' => 'Cat6 Cable',
        ]);

        $supplier = Supplier::factory()->create();
        $product->suppliers()->attach($supplier->id);

        $this->getJson('/warehouse')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Cat6 Cable'])
            ->assertJsonFragment(['name' => 'Networking'])
            ->assertJsonFragment(['email' => $supplier->email]);
    }

    public function test_can_create_product_with_relations(): void
    {
        $category = Category::factory()->create();
        $suppliers = Supplier::factory()->count(2)->create();

        $response = $this->actingAs(User::factory()->create())->withHeaders([
            'X-Scanner-Token' => 'warehouse-scanner-2026',
        ])->postJson('/warehouse', [
            'category_id' => $category->id,
            'sku' => 'CAT6-TEST',
            'title' => 'Cat6 Cable',
            'price' => 120.50,
            'quantity' => 25,
            'location_zone' => 'A1',
            'suppliers' => $suppliers->pluck('id')->all(),
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('products', [
            'sku' => 'CAT6-TEST',
            'category_id' => $category->id,
        ]);

        foreach ($suppliers as $supplier) {
            $this->assertDatabaseHas('product_supplier', [
                'product_id' => $response->json('data.id'),
                'supplier_id' => $supplier->id,
            ]);
        }
    }

    public function test_category_has_many_products(): void
    {
        $category = Category::factory()->create();

        StockItem::factory()->count(2)->create([
            'category_id' => $category->id,
        ]);

        $this->assertCount(2, $category->products);
    }
}
