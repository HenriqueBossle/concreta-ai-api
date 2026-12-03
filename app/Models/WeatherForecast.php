<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeatherForecast extends Model
{
    protected $fillable = [
        'municipality_ibge',
        'date',
        'shift',
        'temp_max',
        'temp_min',
        'rain',
        'wind',
        'source',
        'queried_at',
    ];

    public function riskAssessment() : HasMany{
        return $this->hasMany(RiskAssessment::class);
    }
}
