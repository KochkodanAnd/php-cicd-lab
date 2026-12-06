<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Inventory\StockItem;
use App\Models\User;

class StockItemPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, StockItem $item): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, StockItem $item): bool
    {
        return $user->id === $item->user_id;
    }

    public function delete(User $user, StockItem $item): bool
    {
        return $user->id === $item->user_id;
    }
}
