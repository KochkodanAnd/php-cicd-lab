<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\ExportableInterface;
use App\Traits\JsonExportTrait;

final class Product extends AbstractEntity implements ExportableInterface
{
    use JsonExportTrait;

    public function __construct(int $id, string $createdAt, private string $name, private string $sku)
    {
        parent::__construct($id, $createdAt);
    }

    public function getDetails(): string
    {
        return "{$this->name} (SKU: {$this->sku})";
    }
}
