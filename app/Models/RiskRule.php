<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskRule extends Model
{
    protected $fillable = [
        'variable',
        'threshold', //limite
        'weight',
        'is_active', 
    ];

    protected function casts(): array
    {
        return [
            'threshold' => 'decimal:2',
            'weight' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
