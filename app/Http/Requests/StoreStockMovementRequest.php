<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('product')) ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:stock_in,adjustment'],
            'quantity_change' => ['required', 'integer', 'not_in:0', 'min:-4294967295', 'max:4294967295'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
