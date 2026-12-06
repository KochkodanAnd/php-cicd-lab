<?php

namespace App\Providers;

use App\Models\Inventory\StockItem;
use App\Policies\StockItemPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(StockItem::class, StockItemPolicy::class);
    }
}
