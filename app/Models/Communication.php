<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Communication extends Model
{
    protected $fillable = ['type',
        'content',
        'source',
        'generated_at',
    ];

    public function concreting() : BelongsTo{
        return $this->belongsTo(Concreting::class);
    }
}
