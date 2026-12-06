<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_products(): void
    {
        StockItem::factory()->create([
            'title' => 'Cat6 Cable Test',
        ]);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Cat6 Cable Test')
            ->assertSee('Add product');
    }

    public function test_create_form_validates_input(): void
    {
        $this->actingAs(User::factory()->create())->post('/catalog', [
            'title' => '',
            'price' => 'invalid',
        ])->assertSessionHasErrors(['title', 'price']);
    }

    public function test_product_can_be_created(): void
    {
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();

        $this->actingAs(User::factory()->create())->post('/catalog', [
            'title' => 'Network Switch',
            'sku' => 'LAB7-TEST',
            'price' => 149.99,
            'quantity' => 25,
            'location_zone' => 'A1',
            'category_id' => $category->id,
            'suppliers' => [$supplier->id],
        ])->assertRedirect(route('catalog.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'sku' => 'LAB7-TEST',
        ]);

        $product = StockItem::where('sku', 'LAB7-TEST')->firstOrFail();

        $this->assertDatabaseHas('product_supplier', [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
        ]);
    }

    public function test_product_can_be_updated(): void
    {
        $product = StockItem::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->actingAs(User::findOrFail($product->user_id))->put(route('catalog.update', $product), [
            'title' => 'Updated product',
            'sku' => $product->sku,
            'price' => 200,
            'quantity' => 15,
            'location_zone' => 'B2',
            'category_id' => $product->category_id,
        ])->assertRedirect(route('catalog.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'title' => 'Updated product',
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = StockItem::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->actingAs(User::findOrFail($product->user_id))->delete(route('catalog.destroy', $product))
            ->assertRedirect(route('catalog.index'));

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
