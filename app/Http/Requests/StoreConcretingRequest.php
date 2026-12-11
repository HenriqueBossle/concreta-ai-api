<?php

namespace App\Http\Requests;

use App\Enums\ConcretingStatus;
use App\Enums\Shift;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConcretingRequest extends FormRequest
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
            'date' => ['required', 'date'],
            'shift' => ['required', Rule::enum(Shift::class)],
            'volume_m3' => ['required', 'numeric'],
            'type' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(ConcretingStatus::class)],
        ];
    }
}
