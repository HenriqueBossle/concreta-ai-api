<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RiskAssessmentResource extends JsonResource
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
            'concreting_id' => $this->concreting_id,
            'weather_forecast_id' => $this->weather_forecast_id,
            'level' => $this->level?->value,
            'score' => $this->score,
            'reasons' => $this->reasons,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
