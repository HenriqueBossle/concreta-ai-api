<?php

namespace App\Http\Requests;

use App\Enums\CommunicationSource;
use App\Enums\CommunicationType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommunicationRequest extends FormRequest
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
            'type' => ['required', Rule::enum(CommunicationType::class)],
            'content' => ['required', 'string'],
            'source' => ['required', Rule::enum(CommunicationSource::class)],
            'generated_at' => ['required', 'date'],
        ];
    }
}
