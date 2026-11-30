<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $service) {}

    public function index()
    {
        return ProductResource::collection(Product::all());
    }

    public function store(StoreProductRequest $request)
    {
        Gate::authorize('create', Product::class);

        return new ProductResource($this->service->create($request->validated()));
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        Gate::authorize('update', $product);

        return new ProductResource($this->service->update($product, $request->validated()));
    }
}
