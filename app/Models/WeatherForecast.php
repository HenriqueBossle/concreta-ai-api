<?php

namespace App\Models;

use App\Enums\Shift;
use App\Enums\WeatherForecastSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeatherForecast extends Model
{
    protected $fillable = [
        'municipality_ibge',
        'date',
        'shift', // turno
        'temp_max',
        'temp_min',
        'rain',
        'wind',
        'source', // fonte IMMET
        'queried_at', // consultado em
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'shift' => Shift::class,
            'temp_max' => 'decimal:1',
            'temp_min' => 'decimal:1',
            'rain' => 'decimal:1',
            'wind' => 'decimal:1',
            'source' => WeatherForecastSource::class,
            'queried_at' => 'datetime',
        ];
    }

    public function riskAssessment(): HasMany
    {
        return $this->hasMany(RiskAssessment::class);
    }
}
