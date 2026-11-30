<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $service) {}

    public function index()
    {
        return view('products.index', ['products' => Product::all()]);
    }

    public function store(StoreProductRequest $request)
    {
        Gate::authorize('create', Product::class);
        $this->service->create($request->validated());

        return redirect()->route('products.index');
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        Gate::authorize('update', $product);
        $this->service->update($product, $request->validated());

        return redirect()->route('products.index');
    }
}
