<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Concreting extends Model
{
    protected $fillable = [
        "date",
        "shift",
        "volume_m3",
        "type",
        "status"
    ];

    public function construction() : BelongsTo{
        return $this->belongsTo(Construction::class);
    }

}
