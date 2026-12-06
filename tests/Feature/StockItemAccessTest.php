<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockItemAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_items(): void
    {
        StockItem::factory()->count(3)->create();

        $this->getJson('/warehouse')
            ->assertOk()
            ->assertJsonCount(3, 'data.data');
    }

    public function test_missing_token_is_blocked(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/warehouse', [])
            ->assertStatus(403);
    }

    public function test_valid_token_creates_item(): void
    {
        $category = Category::factory()->create();

        $this->actingAs(User::factory()->create())->withHeaders([
            'X-Scanner-Token' => 'warehouse-scanner-2026',
        ])->postJson('/warehouse', [
            'category_id' => $category->id,
            'sku' => 'TEST-001',
            'title' => 'Network Switch',
            'price' => 150,
            'quantity' => 10,
            'location_zone' => 'A1',
        ])->assertStatus(201)
            ->assertHeader('X-Security-Policy', 'Enforced');
    }

    public function test_missing_item_returns_404(): void
    {
        $this->getJson('/warehouse/999')
            ->assertNotFound();
    }

    public function test_invalid_item_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->withHeaders([
            'X-Scanner-Token' => 'warehouse-scanner-2026',
        ])->postJson('/warehouse', [])
            ->assertStatus(422);
    }
}
