<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory\StockItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockItemController extends Controller
{
    public function index(): JsonResponse
    {
        $items = StockItem::with(['category', 'suppliers'])
            ->where('is_active', true)
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $item = StockItem::with(['category', 'suppliers'])->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $item,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'title' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'location_zone' => ['required', 'string', 'max:50'],
            'suppliers' => ['sometimes', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ]);

        $item = DB::transaction(function () use ($validated) {
            $validated['user_id'] = auth()->id();
            $suppliers = $validated['suppliers'] ?? [];
            unset($validated['suppliers']);

            $item = StockItem::create($validated);
            $item->suppliers()->sync($suppliers);

            return $item->load(['category', 'suppliers']);
        });

        return response()->json([
            'status' => 'created',
            'data' => $item,
        ], 201);
    }
}
