<?php

namespace App\Http\Requests\Configuration;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $cityId = $this->route('id');

        return [
            'city_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities', 'city_name')->ignore($cityId),
            ],
        ];
    }
}
