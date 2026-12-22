<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WeatherForecastResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'municipality_ibge' => $this->municipality_ibge,
            'date' => $this->date,
            'shift' => $this->shift?->value,
            'temp_max' => $this->temp_max,
            'temp_min' => $this->temp_min,
            'rain' => $this->rain,
            'wind' => $this->wind,
            'source' => $this->source?->value,
            'queried_at' => $this->queried_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
