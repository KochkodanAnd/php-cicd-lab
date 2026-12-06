<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class StockItemAccessTest extends TestCase
{
    private array $item = [
        'sku' => 'SW-24',
        'title' => 'Network Switch',
        'quantity' => 10,
        'location_zone' => 'D1',
    ];

    public function test_index_returns_items(): void
    {
        $this->getJson('/warehouse')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_missing_token_is_blocked(): void
    {
        $this->postJson('/warehouse', $this->item)
            ->assertStatus(403)
            ->assertJson(['status' => 'access_denied']);
    }

    public function test_valid_token_creates_item(): void
    {
        $this->withHeaders([
            'X-Scanner-Token' => 'warehouse-scanner-2026',
        ])->postJson('/warehouse', $this->item)
            ->assertStatus(201)
            ->assertHeader('X-Security-Policy', 'Enforced');
    }

    public function test_missing_item_returns_404(): void
    {
        $this->getJson('/warehouse/999')
            ->assertStatus(404);
    }

    public function test_invalid_item_is_rejected(): void
    {
        $this->withHeaders([
            'X-Scanner-Token' => 'warehouse-scanner-2026',
        ])->postJson('/warehouse', [])
            ->assertStatus(422);
    }
}
