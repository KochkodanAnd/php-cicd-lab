<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockItemController extends Controller
{
    private array $items = [
        ['id' => 1, 'sku' => 'CAT6-305', 'title' => 'Cat6 Cable', 'quantity' => 25, 'location_zone' => 'A1'],
        ['id' => 2, 'sku' => 'RJ45-100', 'title' => 'RJ45 Connectors', 'quantity' => 100, 'location_zone' => 'B2'],
        ['id' => 3, 'sku' => 'RG6-305', 'title' => 'RG6 Cable', 'quantity' => 15, 'location_zone' => 'C1'],
    ];

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->items,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        foreach ($this->items as $item) {
            if ($item['id'] === (int) $id) {
                return response()->json([
                    'status' => 'success',
                    'data' => $item,
                ]);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Stock item not found',
        ], 404);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'location_zone' => ['required', 'string', 'max:50'],
        ]);

        $item = array_merge(
            ['id' => count($this->items) + 1],
            $validated
        );

        $this->items[] = $item;

        return response()->json([
            'status' => 'created',
            'data' => $item,
        ], 201);
    }
}
