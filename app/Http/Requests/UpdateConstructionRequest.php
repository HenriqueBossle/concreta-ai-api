<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConstructionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'customer' => ['sometimes', 'required', 'string', 'max:255'],
            'municipality_ibge' => ['sometimes', 'required', 'string', 'max:255'],
            'tecnical_lead' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
