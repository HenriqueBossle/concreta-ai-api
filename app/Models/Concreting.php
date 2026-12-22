<?php

namespace App\Models;

use App\Enums\ConcretingStatus;
use App\Enums\Shift;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Concreting extends Model
{
    protected $fillable = [
        'construction_id',
        'date',
        'shift', // turno
        'volume_m3',
        'type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'shift' => Shift::class,
            'volume_m3' => 'decimal:2',
            'status' => ConcretingStatus::class,
        ];
    }

    public function construction(): BelongsTo
    {
        return $this->belongsTo(Construction::class);
    }

    public function riskAssessments(): HasMany
    {
        return $this->hasMany(RiskAssessment::class);
    }
}
