<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_creates_product_with_suppliers_and_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $suppliers = Supplier::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/products', [
            'title' => 'Cat6 Cable',
            'sku' => 'LAB9-API',
            'price' => 150,
            'quantity' => 25,
            'location_zone' => 'A1',
            'category_id' => $category->id,
            'suppliers' => $suppliers->pluck('id')->all(),
        ])->assertCreated()
            ->assertJsonPath('data.title', 'Cat6 Cable');

        $this->assertDatabaseHas('products', [
            'sku' => 'LAB9-API',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseCount('product_supplier', 2);

        Queue::assertPushed(SendProductCreatedNotificationJob::class);
    }

    public function test_web_and_api_share_business_logic(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();

        $data = [
            'title' => 'Network Switch',
            'price' => 200,
            'quantity' => 10,
            'location_zone' => 'B2',
            'category_id' => $category->id,
            'suppliers' => [$supplier->id],
        ];

        $this->actingAs($user)
            ->post('/catalog', $data + ['sku' => 'WEB-9'])
            ->assertRedirect(route('catalog.index'));

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/products', $data + ['sku' => 'API-9'])
            ->assertCreated();

        $web = StockItem::where('sku', 'WEB-9')->firstOrFail();
        $api = StockItem::where('sku', 'API-9')->firstOrFail();

        $this->assertEquals(
            $web->only(['title', 'price', 'quantity', 'category_id', 'user_id']),
            $api->only(['title', 'price', 'quantity', 'category_id', 'user_id'])
        );

        $this->assertDatabaseCount('products', 2);
        $this->assertDatabaseCount('product_supplier', 2);

        Queue::assertPushed(SendProductCreatedNotificationJob::class, 2);
    }
}
