<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory\Supplier;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Supplier::withCount('products')->get());
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(
            Supplier::with('products')->findOrFail((int) $id)
        );
    }
}
