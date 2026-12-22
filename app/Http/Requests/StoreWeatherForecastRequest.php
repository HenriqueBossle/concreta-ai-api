<?php

namespace App\Http\Requests;

use App\Enums\Shift;
use App\Enums\WeatherForecastSource;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWeatherForecastRequest extends FormRequest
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
            'municipality_ibge' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'shift' => ['required', Rule::enum(Shift::class)],
            'temp_max' => ['required', 'numeric'],
            'temp_min' => ['required', 'numeric'],
            'rain' => ['required', 'numeric'],
            'wind' => ['required', 'numeric'],
            'source' => ['required', Rule::enum(WeatherForecastSource::class)],
            'queried_at' => ['required', 'date'],
        ];
    }
}
