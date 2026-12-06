<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Category::withCount('products')->get());
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(
            Category::with('products')->findOrFail((int) $id)
        );
    }
}
