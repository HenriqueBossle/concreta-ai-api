<?php

namespace App\Http\Requests;

use App\Enums\Shift;
use App\Enums\WeatherForecastSource;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWeatherForecastRequest extends FormRequest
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
            'municipality_ibge' => ['sometimes', 'required', 'string', 'max:255'],
            'date' => ['sometimes', 'required', 'date'],
            'shift' => ['sometimes', 'required', Rule::enum(Shift::class)],
            'temp_max' => ['sometimes', 'required', 'numeric'],
            'temp_min' => ['sometimes', 'required', 'numeric'],
            'rain' => ['sometimes', 'required', 'numeric'],
            'wind' => ['sometimes', 'required', 'numeric'],
            'source' => ['sometimes', 'required', Rule::enum(WeatherForecastSource::class)],
            'queried_at' => ['sometimes', 'required', 'date'],
        ];
    }
}
