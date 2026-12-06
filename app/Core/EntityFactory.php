<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\AbstractEntity;
use App\Models\Product;
use App\Models\Supplier;

final class EntityFactory
{
    public static function createEntity(string $type, array $data): AbstractEntity
    {
        return match ($type) {
            'product' => new Product(...$data),
            'supplier' => new Supplier(...$data),
            default => throw new \InvalidArgumentException("Unknown type: $type"),
        };
    }
}
