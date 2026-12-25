<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('product')) ?? false;
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:160'],
            'sku' => [
                'required', 'string', 'max:80',
                Rule::unique('products', 'sku')
                    ->where('company_id', $this->user()->company_id)
                    ->ignore($product instanceof Product ? $product->id : null),
            ],
            'category_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')->where('company_id', $this->user()->company_id),
            ],
            'price_minor' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'low_stock_level' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
