<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_product(): void
    {
        $this->postJson('/api/v1/products', [])
            ->assertStatus(401);
    }

    public function test_user_cannot_delete_another_users_product(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $product = StockItem::factory()->create([
            'user_id' => $owner->id,
        ]);

        Sanctum::actingAs($intruder);

        $this->deleteJson("/api/v1/products/{$product->id}")
            ->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/catalog/create')
            ->assertRedirect('/login');
    }

    public function test_user_cannot_edit_another_users_product(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $product = StockItem::factory()->create([
            'user_id' => $owner->id,
        ]);

        $this->actingAs($intruder)
            ->get("/catalog/{$product->id}/edit")
            ->assertStatus(403);
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/products', [
            'title' => 'Cat6 Cable',
            'sku' => 'LAB8-TEST',
            'price' => 149.99,
            'quantity' => 25,
            'location_zone' => 'A1',
            'category_id' => $category->id,
        ])->assertStatus(201);

        $this->assertDatabaseHas('products', [
            'sku' => 'LAB8-TEST',
            'user_id' => $user->id,
        ]);
    }

    public function test_owner_can_delete_product(): void
    {
        $user = User::factory()->create();

        $product = StockItem::factory()->create([
            'user_id' => $user->id,
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/v1/products/{$product->id}")
            ->assertStatus(204);
    }

    public function test_api_registration_returns_token(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => 'Test User',
            'email' => 'lab8@example.com',
            'password' => 'DemoPassword123',
            'password_confirmation' => 'DemoPassword123',
        ])->assertStatus(201)
            ->assertJsonStructure(['user', 'token']);
    }
}
