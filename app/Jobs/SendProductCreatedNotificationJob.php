<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Inventory\StockItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendProductCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public StockItem $product) {}

    public function handle(): void
    {
        Log::info('Warehouse product created', [
            'product_id' => $this->product->id,
            'sku' => $this->product->sku,
            'owner_id' => $this->product->user_id,
        ]);
    }
}
