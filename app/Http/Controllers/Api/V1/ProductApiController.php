<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Inventory\StockItem;
use App\Services\ProductService;
use OpenApi\Attributes as OA;

class ProductApiController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    #[OA\Get(
        path: '/products',
        summary: 'List products',
        tags: ['Products'],
        responses: [
            new OA\Response(response: 200, description: 'Success'),
        ]
    )]
    public function index()
    {
        return ProductResource::collection(
            $this->productService->getPaginatedList()
        );
    }

    #[OA\Get(
        path: '/products/{id}',
        summary: 'Get product',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(StockItem $product)
    {
        return new ProductResource($product->load(['category', 'suppliers']));
    }

    #[OA\Post(
        path: '/products',
        summary: 'Create product',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'sku', 'price', 'quantity', 'location_zone', 'category_id'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Cat6 Cable'),
                    new OA\Property(property: 'sku', type: 'string', example: 'LAB8-001'),
                    new OA\Property(property: 'price', type: 'number', example: 149.99),
                    new OA\Property(property: 'quantity', type: 'integer', example: 25),
                    new OA\Property(property: 'location_zone', type: 'string', example: 'A1'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'suppliers', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreProductRequest $request)
    {
        $this->authorize('create', StockItem::class);

        $product = $this->productService->createProduct($request->validated(), $request->user());

        return (new ProductResource(
            $product->load(['category', 'suppliers'])
        ))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/products/{id}',
        summary: 'Update owned product',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'sku', 'price', 'quantity', 'location_zone', 'category_id'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Updated cable'),
                    new OA\Property(property: 'sku', type: 'string', example: 'LAB8-001'),
                    new OA\Property(property: 'price', type: 'number', example: 159.99),
                    new OA\Property(property: 'quantity', type: 'integer', example: 30),
                    new OA\Property(property: 'location_zone', type: 'string', example: 'B2'),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                    new OA\Property(property: 'suppliers', type: 'array', items: new OA\Items(type: 'integer')),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdateProductRequest $request, StockItem $product)
    {
        $this->authorize('update', $product);

        $product = $this->productService->updateProduct($product, $request->validated());

        return new ProductResource($product->load(['category', 'suppliers']));
    }

    #[OA\Delete(
        path: '/products/{id}',
        summary: 'Delete owned product',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Deleted'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function destroy(StockItem $product)
    {
        $this->authorize('delete', $product);

        $this->productService->deleteProduct($product);

        return response()->noContent();
    }
}
