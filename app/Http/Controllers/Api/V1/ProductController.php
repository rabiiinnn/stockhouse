<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(): mixed
    {
        $this->authorize('viewAny', Product::class);

        return ProductResource::collection(Product::query()->with('category')->orderBy('name')->paginate(15));
    }

    public function store(StoreProductRequest $request, StockService $stockService): ProductResource
    {
        $data = $request->validated();
        $initialStock = (int) $data['stock_quantity'];
        $data['stock_quantity'] = 0;
        $product = DB::transaction(function () use ($data, $initialStock, $request, $stockService): Product {
            $product = Product::query()->create($data);
            if ($initialStock > 0) {
                $stockService->stockIn($product, $initialStock, $request->user(), 'Starting stock');
            }

            return $product;
        });

        return new ProductResource($product->load('category'));
    }

    public function show(Product $product): ProductResource
    {
        $this->authorize('view', $product);

        return new ProductResource($product->load('category'));
    }

    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product->load('category'));
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);
        $product->delete();

        return response()->json(status: 204);
    }
}
