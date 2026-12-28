<?php

namespace App\Models;

use App\Enums\RiskAssessmentLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAssessment extends Model
{
    protected $fillable = [
        'level', // nivel de risco ex: ALTO|MEDIO|BAIXO
        'score', // pontuacao
        'reasons', // motivo
    ];

    protected function casts(): array
    {
        return [
            'level' => RiskAssessmentLevel::class,
            'score' => 'integer',
            'reasons' => 'array',
        ];
    }

    public function concreting(): BelongsTo
    {
        return $this->belongsTo(Concreting::class);
    }

    public function weatherForecast(): BelongsTo
    {
        return $this->belongsTo(WeatherForecast::class);
    }
}
