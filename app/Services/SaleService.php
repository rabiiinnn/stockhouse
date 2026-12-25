<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     */
    public function create(User $actor, ?int $customerId, array $items): Sale
    {
        return DB::transaction(function () use ($actor, $customerId, $items): Sale {
            if ($customerId !== null) {
                Customer::query()->whereKey($customerId)->where('company_id', $actor->company_id)->firstOrFail();
            }

            $quantities = collect($items)->mapWithKeys(fn (array $item): array => [(int) $item['product_id'] => (int) $item['quantity']]);
            $productIds = $quantities->keys()->sort()->values();
            $products = Product::query()
                ->where('company_id', $actor->company_id)
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages(['items' => 'One or more products are unavailable.']);
            }

            $lineItems = [];
            $subtotal = 0;

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages(['items' => "Not enough stock for {$product->name}."]);
                }

                $lineTotal = $product->price_minor * $quantity;
                $subtotal += $lineTotal;

                if ($subtotal > 9_000_000_000_000_000_000) {
                    throw ValidationException::withMessages(['items' => 'Sale total exceeds the supported amount.']);
                }

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price_minor' => $product->price_minor,
                    'line_total_minor' => $lineTotal,
                ];
            }

            $sale = Sale::query()->create([
                'company_id' => $actor->company_id,
                'customer_id' => $customerId,
                'user_id' => $actor->id,
                'invoice_number' => 'INV-'.now()->format('Ymd').'-'.Str::upper((string) Str::ulid()),
                'status' => 'completed',
                'subtotal_minor' => $subtotal,
                'total_minor' => $subtotal,
                'sold_at' => now(),
            ]);

            foreach ($lineItems as $lineItem) {
                /** @var Product $product */
                $product = $lineItem['product'];
                $stockAfter = $product->stock_quantity - $lineItem['quantity'];
                $product->update(['stock_quantity' => $stockAfter]);

                $sale->items()->create([
                    'company_id' => $actor->company_id,
                    'product_id' => $product->id,
                    'quantity' => $lineItem['quantity'],
                    'unit_price_minor' => $lineItem['unit_price_minor'],
                    'line_total_minor' => $lineItem['line_total_minor'],
                ]);

                StockMovement::query()->create([
                    'company_id' => $actor->company_id,
                    'product_id' => $product->id,
                    'user_id' => $actor->id,
                    'type' => 'sale',
                    'quantity_change' => -$lineItem['quantity'],
                    'stock_after' => $stockAfter,
                    'note' => 'Sale '.$sale->invoice_number,
                ]);
            }

            return $sale->load(['items.product', 'customer', 'user']);
        }, 3);
    }
}
