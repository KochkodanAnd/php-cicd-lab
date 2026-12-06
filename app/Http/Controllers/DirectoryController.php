<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Inventory\Category;
use App\Models\Inventory\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DirectoryController extends Controller
{
    private function config(Request $request): array
    {
        return $request->routeIs('category-ui.*')
            ? [Category::class, 'Categories', 'category-ui']
            : [Supplier::class, 'Suppliers', 'supplier-ui'];
    }

    public function index(Request $request)
    {
        [$model, $title, $prefix] = $this->config($request);

        $items = $model::withCount('products')->paginate(10);

        return view('directory.index', compact('items', 'title', 'prefix'));
    }

    public function create(Request $request)
    {
        [$model, $title, $prefix] = $this->config($request);

        $item = new $model;
        $editing = false;

        return view('directory.form', compact('item', 'title', 'prefix', 'editing'));
    }

    public function edit(Request $request, string $id)
    {
        [$model, $title, $prefix] = $this->config($request);

        $item = $model::findOrFail($id);
        $editing = true;

        return view('directory.form', compact('item', 'title', 'prefix', 'editing'));
    }

    private function validated(Request $request, ?string $id = null): array
    {
        [$model] = $this->config($request);

        if ($model === Category::class) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($id)],
                'description' => ['nullable', 'string'],
            ]);

            $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(6));

            return $data;
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('suppliers', 'email')->ignore($id)],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);
    }

    public function store(Request $request)
    {
        [$model, $title, $prefix] = $this->config($request);

        $model::create($this->validated($request));

        return redirect()->route($prefix.'.index')
            ->with('success', 'Record created successfully!');
    }

    public function update(Request $request, string $id)
    {
        [$model, $title, $prefix] = $this->config($request);

        $model::findOrFail($id)->update($this->validated($request, $id));

        return redirect()->route($prefix.'.index')
            ->with('success', 'Record updated successfully!');
    }

    public function destroy(Request $request, string $id)
    {
        [$model, $title, $prefix] = $this->config($request);

        $item = $model::findOrFail($id);

        if ($model === Category::class && $item->products()->exists()) {
            return redirect()->route($prefix.'.index')
                ->withErrors(['delete' => 'Cannot delete a category containing products.']);
        }

        $item->delete();

        return redirect()->route($prefix.'.index')
            ->with('success', 'Record deleted successfully!');
    }
}
