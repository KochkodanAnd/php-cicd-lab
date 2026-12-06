<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use Illuminate\Http\JsonResponse;

class WarehouseReportController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'warehouse' => 'Main warehouse',
            'total_products' => StockItem::count(),
            'total_quantity' => StockItem::sum('quantity'),
            'total_categories' => Category::count(),
            'total_suppliers' => Supplier::count(),
        ]);
    }
}
