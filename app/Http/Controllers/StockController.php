<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Product $product): View
    {
        $this->authorize('view', $product);

        return view('stock.index', [
            'product' => $product,
            'movements' => StockMovement::query()->where('product_id', $product->id)->with('user')->latest()->paginate(20),
        ]);
    }

    public function store(StoreStockMovementRequest $request, Product $product, StockService $stockService): RedirectResponse
    {
        $data = $request->validated();

        if ($data['type'] === 'stock_in') {
            if ((int) $data['quantity_change'] < 1) {
                throw ValidationException::withMessages(['quantity_change' => 'Stock in must add a positive quantity.']);
            }

            $stockService->stockIn($product, (int) $data['quantity_change'], $request->user(), $data['note'] ?? null);
        } else {
            $stockService->adjust($product, (int) $data['quantity_change'], $request->user(), $data['note'] ?? null);
        }

        return back()->with('status', 'Stock updated and movement recorded.');
    }
}
