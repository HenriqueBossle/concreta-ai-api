<?php

namespace App\Http\Requests;

use App\Enums\RiskAssessmentLevel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRiskAssessmentRequest extends FormRequest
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
            'level' => ['sometimes', 'required', Rule::enum(RiskAssessmentLevel::class)],
            'score' => ['sometimes', 'required', 'integer'],
            'reasons' => ['sometimes', 'required', 'array'],
        ];
    }
}
