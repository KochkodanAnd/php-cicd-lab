<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory\Category;
use App\Models\Inventory\StockItem;
use App\Models\Inventory\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    public function index()
    {
        $items = StockItem::with(['category', 'suppliers'])
            ->latest('id')->paginate(10);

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

    private function validated(Request $request, ?StockItem $item = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'sku' => ['required', 'string', Rule::unique('products', 'sku')->ignore($item?->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'location_zone' => ['required', 'string', 'max:50'],
            'category_id' => ['required', 'exists:categories,id'],
            'suppliers' => ['nullable', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', StockItem::class);
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        DB::transaction(function () use ($data) {
            $ids = $data['suppliers'] ?? [];
            unset($data['suppliers']);

            $item = StockItem::create($data);
            $item->suppliers()->sync($ids);
        });

        return redirect()->route('catalog.index')
            ->with('success', 'Product created successfully!');
    }

    public function update(Request $request, StockItem $catalog)
    {
        $this->authorize('update', $catalog);
        $data = $this->validated($request, $catalog);

        DB::transaction(function () use ($data, $catalog) {
            $ids = $data['suppliers'] ?? [];
            unset($data['suppliers']);

            $catalog->update($data);
            $catalog->suppliers()->sync($ids);
        });

        return redirect()->route('catalog.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(StockItem $catalog)
    {
        $this->authorize('delete', $catalog);
        $catalog->delete();

        return redirect()->route('catalog.index')
            ->with('success', 'Product deleted successfully!');
    }
}
