<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Sale::class);

        return view('sales.index', [
            'sales' => Sale::query()->with(['customer', 'user'])->withCount('items')->latest('sold_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Sale::class);

        return view('sales.create', [
            'products' => Product::query()->where('stock_quantity', '>', 0)->orderBy('name')->get(),
            'customers' => Customer::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSaleRequest $request, SaleService $saleService): RedirectResponse
    {
        $data = $request->validated();
        $sale = $saleService->create(
            $request->user(),
            isset($data['customer_id']) ? (int) $data['customer_id'] : null,
            $data['items'],
        );

        return redirect()->route('sales.show', $sale)->with('status', 'Sale saved and stock updated.');
    }

    public function show(Sale $sale): View
    {
        $this->authorize('view', $sale);

        return view('sales.show', ['sale' => $sale->load(['items.product', 'customer', 'user'])]);
    }
}
