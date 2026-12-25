<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmailInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view', $this->route('sale')) ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}
