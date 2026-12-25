<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function stockIn(Product $product, int $quantity, User $actor, ?string $note = null): Product
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages(['quantity' => 'Stock in quantity must be greater than zero.']);
        }

        return $this->changeStock($product, $quantity, 'stock_in', $actor, $note);
    }

    public function adjust(Product $product, int $quantityChange, User $actor, ?string $note = null): Product
    {
        if ($quantityChange === 0) {
            throw ValidationException::withMessages(['quantity_change' => 'An adjustment must change stock.']);
        }

        return $this->changeStock($product, $quantityChange, 'adjustment', $actor, $note);
    }

    private function changeStock(Product $product, int $quantityChange, string $type, User $actor, ?string $note): Product
    {
        return DB::transaction(function () use ($product, $quantityChange, $type, $actor, $note): Product {
            $lockedProduct = Product::query()
                ->where('company_id', $actor->company_id)
                ->whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStock = $lockedProduct->stock_quantity + $quantityChange;

            if ($newStock < 0) {
                throw ValidationException::withMessages(['quantity_change' => 'Stock cannot become negative.']);
            }

            if ($newStock > 4_294_967_295) {
                throw ValidationException::withMessages(['quantity_change' => 'Stock exceeds the supported limit.']);
            }

            $lockedProduct->update(['stock_quantity' => $newStock]);
            StockMovement::query()->create([
                'company_id' => $actor->company_id,
                'product_id' => $lockedProduct->id,
                'user_id' => $actor->id,
                'type' => $type,
                'quantity_change' => $quantityChange,
                'stock_after' => $newStock,
                'note' => $note,
            ]);

            return $lockedProduct->refresh();
        }, 3);
    }
}
