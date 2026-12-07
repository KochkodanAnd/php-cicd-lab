<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use App\Services\ProductService;

class CatalogController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index()
    {
        $items = $this->productService->getPaginatedList();

        return view('catalog.index', compact('items'));
    }

    public function create()
    {
        return view('catalog.form', [
            'item' => new StockItem,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'editing' => false,
        ]);
    }

    public function show(StockItem $catalog)
    {
        return view('catalog.show', [
            'item' => $catalog->load(['category', 'suppliers']),
        ]);
    }

    public function edit(StockItem $catalog)
    {
        $this->authorize('update', $catalog);

        return view('catalog.form', [
            'item' => $catalog->load('suppliers'),
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'editing' => true,
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $this->authorize('create', StockItem::class);
        $this->productService->createProduct($request->validated(), $request->user());

        return redirect()->route('catalog.index')
            ->with('success', 'Product created successfully!');
    }

    public function update(UpdateProductRequest $request, StockItem $catalog)
    {
        $this->authorize('update', $catalog);
        $this->productService->updateProduct($catalog, $request->validated());

        return redirect()->route('catalog.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(StockItem $catalog)
    {
        $this->authorize('delete', $catalog);
        $this->productService->deleteProduct($catalog);

        return redirect()->route('catalog.index')
            ->with('success', 'Product deleted successfully!');
    }
}
