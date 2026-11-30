<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Product;
class ProductPolicy
{
    public function create(User $user): bool
    {
        return true;
    }
    public function update(User $user, Product $product): bool
    {
        return true;
    }
}
