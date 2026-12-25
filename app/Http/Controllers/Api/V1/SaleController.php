<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use App\Services\SaleService;

class SaleController extends Controller
{
    public function index(): mixed
    {
        $this->authorize('viewAny', Sale::class);

        return SaleResource::collection(Sale::query()->with(['customer', 'items.product'])->latest('sold_at')->paginate(15));
    }

    public function store(StoreSaleRequest $request, SaleService $saleService): SaleResource
    {
        $data = $request->validated();
        $sale = $saleService->create($request->user(), isset($data['customer_id']) ? (int) $data['customer_id'] : null, $data['items']);

        return new SaleResource($sale->load(['customer', 'items.product']));
    }

    public function show(Sale $sale): SaleResource
    {
        $this->authorize('view', $sale);

        return new SaleResource($sale->load(['customer', 'items.product']));
    }
}
