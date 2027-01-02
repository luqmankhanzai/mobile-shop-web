<?php

namespace App\Http\Requests\Configuration;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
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
        $companyId = $this->route('id');

        return [
            'company_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('companies', 'company_name')->ignore($companyId),
            ],
        ];
    }
}
