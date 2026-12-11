<?php

namespace App\Http\Requests;

use App\Enums\CommunicationSource;
use App\Enums\CommunicationType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCommunicationRequest extends FormRequest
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
            'type' => ['sometimes', 'required', Rule::enum(CommunicationType::class)],
            'content' => ['sometimes', 'required', 'string'],
            'source' => ['sometimes', 'required', Rule::enum(CommunicationSource::class)],
            'generated_at' => ['sometimes', 'required', 'date'],
        ];
    }
}
