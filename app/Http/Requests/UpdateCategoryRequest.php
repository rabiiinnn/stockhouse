<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('category')) ?? false;
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => [
                'required', 'string', 'max:120',
                Rule::unique('categories', 'name')
                    ->where('company_id', $this->user()->company_id)
                    ->ignore($category instanceof Category ? $category->id : null),
            ],
        ];
    }
}
