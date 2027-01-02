<?php

namespace App\Http\Requests\Configuration;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductVariantColorRequest extends FormRequest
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
        $colorId = $this->route('id');

        return [
            'product_variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'color_name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('product_variant_colors', 'color_name')
                    ->where(fn ($query) => $query->where('product_variant_id', $this->input('product_variant_id')))
                    ->ignore($colorId),
            ],
        ];
    }
}
