<?php

declare(strict_types=1);

namespace App\Models;

final class Supplier extends AbstractEntity
{
    public function __construct(int $id, string $createdAt, private string $name, private string $email)
    {
        parent::__construct($id, $createdAt);
    }

    public function getDetails(): string
    {
        return "{$this->name} (Email: {$this->email})";
    }
}
