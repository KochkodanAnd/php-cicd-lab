<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Inventory\StockItem;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductService
{
    public function getPaginatedList(int $perPage = 10): LengthAwarePaginator
    {
        return StockItem::with(['category', 'suppliers'])
            ->latest('id')
            ->paginate($perPage);
    }

    public function createProduct(array $data, User $author): StockItem
    {
        $product = DB::transaction(function () use ($data, $author) {
            $suppliers = $data['suppliers'] ?? [];
            unset($data['suppliers']);

            $data['user_id'] = $author->id;

            $product = StockItem::create($data);
            $product->suppliers()->sync($suppliers);

            return $product->load(['category', 'suppliers']);
        });

        SendProductCreatedNotificationJob::dispatch($product)->afterCommit();

        return $product;
    }

    public function updateProduct(StockItem $product, array $data): StockItem
    {
        return DB::transaction(function () use ($product, $data) {
            $suppliers = $data['suppliers'] ?? [];
            unset($data['suppliers']);

            $product->update($data);
            $product->suppliers()->sync($suppliers);

            return $product->load(['category', 'suppliers']);
        });
    }

    public function deleteProduct(StockItem $product): void
    {
        DB::transaction(function () use ($product) {
            $product->suppliers()->detach();
            $product->delete();
        });
    }

    public function calculateDiscountedPrice(float $price, float $discountPercent): float
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException('Invalid discount percentage.');
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }
}
