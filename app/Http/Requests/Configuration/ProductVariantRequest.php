<?php

namespace App\Http\Requests\Configuration;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductVariantRequest extends FormRequest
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
        $variantId = $this->route('id');

        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'ram' => ['required', 'string', 'max:30'],
            'storage' => [
                'required',
                'string',
                'max:30',
                Rule::unique('product_variants', 'storage')
                    ->where(fn ($query) => $query
                        ->where('product_id', $this->input('product_id'))
                        ->where('ram', $this->input('ram')))
                    ->ignore($variantId),
            ],
        ];
    }
}
