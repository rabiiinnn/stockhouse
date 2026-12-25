<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Product::class);

        return view('products.index', ['products' => Product::query()->with('category')->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('products.form', [
            'product' => new Product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request, StockService $stockService): RedirectResponse
    {
        $data = $request->validated();
        $initialStock = (int) $data['stock_quantity'];
        $data['stock_quantity'] = 0;

        DB::transaction(function () use ($data, $initialStock, $request, $stockService): void {
            $product = Product::query()->create($data);

            if ($initialStock > 0) {
                $stockService->stockIn($product, $initialStock, $request->user(), 'Starting stock');
            }
        });

        return redirect()->route('products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $product->delete();

        return back()->with('status', 'Product deleted.');
    }
}
