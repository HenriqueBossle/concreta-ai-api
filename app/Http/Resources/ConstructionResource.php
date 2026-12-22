<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConstructionResource extends JsonResource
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
            'name' => $this->name,
            'customer' => $this->customer,
            'municipality_ibge' => $this->municipality_ibge,
            'tecnical_lead' => $this->tecnical_lead,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
