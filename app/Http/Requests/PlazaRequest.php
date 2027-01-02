<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlazaRequest extends FormRequest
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
        $plazaId = $this->route('id');

        return [
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'plaza_name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('plazas', 'plaza_name')
                    ->where(fn ($query) => $query->where('city_id', $this->input('city_id')))
                    ->ignore($plazaId),
            ],
            'address' => ['nullable', 'string', 'max:255'],
        ];
    }
}
