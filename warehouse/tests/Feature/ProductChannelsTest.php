<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductChannelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_and_api_create_equivalent_products(): void
    {
        $user = User::factory()->create();
        $data = ['name' => 'Laptop', 'sku' => 'WH-001', 'price' => 850];

        $this->actingAs($user)
            ->post('/products', $data)
            ->assertRedirect('/products');

        $this->assertDatabaseHas('products', $data);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/products', $data)
            ->assertSuccessful();

        $this->assertDatabaseCount('products', 2);
        $products = Product::orderBy('id')->get();

        $this->assertSame(
            $products[0]->only(['name', 'sku', 'price']),
            $products[1]->only(['name', 'sku', 'price'])
        );
    }
}
