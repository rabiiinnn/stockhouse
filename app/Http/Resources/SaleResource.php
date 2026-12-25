<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'status' => $this->status,
            'subtotal_minor' => $this->subtotal_minor,
            'total_minor' => $this->total_minor,
            'sold_at' => $this->sold_at,
            'customer' => $this->whenLoaded('customer', fn () => $this->customer ? ['id' => $this->customer->id, 'name' => $this->customer->name] : null),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => ['id' => $item->id, 'product_id' => $item->product_id, 'product_name' => $item->product?->name, 'quantity' => $item->quantity, 'unit_price_minor' => $item->unit_price_minor, 'line_total_minor' => $item->line_total_minor])),
        ];
    }
}
