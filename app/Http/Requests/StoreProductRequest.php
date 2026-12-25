<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Product::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'sku' => [
                'required', 'string', 'max:80',
                Rule::unique('products', 'sku')->where('company_id', $this->user()->company_id),
            ],
            'category_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')->where('company_id', $this->user()->company_id),
            ],
            'price_minor' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'low_stock_level' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
