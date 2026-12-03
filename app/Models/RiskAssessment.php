<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAssessment extends Model
{
    protected $fillable = [
        "level",
        "score",
        "reasons"
    ];

    protected function casts(): array
    {
        return [
            'reasons' => 'array',
        ];
    }

    public function concreting() : BelongsTo{
        return $this->belongsTo(Concreting::class);
    }

    public function weatherForecast() : BelongsTo{
        return $this->belongsTo(WeatherForecast::class);
    }

}
