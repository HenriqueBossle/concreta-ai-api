<?php

namespace App\Models;

use App\Enums\CommunicationSource;
use App\Enums\CommunicationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Communication extends Model
{
    protected $fillable = [
        'type',
        'content',
        'source',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => CommunicationType::class,
            'source' => CommunicationSource::class,
            'generated_at' => 'datetime',
        ];
    }

    public function concreting(): BelongsTo
    {
        return $this->belongsTo(Concreting::class);
    }
}
