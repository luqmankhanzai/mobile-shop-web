<?php

namespace App\Http\Requests\Configuration;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $productId = $this->route('id');

        return [
            'company_id' => ['required', 'integer', 'exists:companies,id'],
            'product_name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('products', 'product_name')
                    ->where(fn ($query) => $query->where('company_id', $this->input('company_id')))
                    ->ignore($productId),
            ],
        ];
    }
}
