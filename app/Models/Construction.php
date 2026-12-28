<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Construction extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'customer',
        'municipality_ibge',
        'tecnical_lead', // Responsavel tecnico
    ];

    public function concreting(): HasMany
    {
        return $this->hasMany(Concreting::class);
    }

    public function riskAssessment(): HasMany
    {
        return $this->hasMany(RiskAssessment::class);
    }

    public function communications()
    {
        return $this->hasMany(Communication::class);
    }
}
