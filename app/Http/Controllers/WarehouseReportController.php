<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class WarehouseReportController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'warehouse' => 'Main warehouse',
            'total_products' => 3,
            'total_quantity' => 140,
        ]);
    }
}
