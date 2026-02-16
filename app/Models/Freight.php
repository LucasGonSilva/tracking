<?php

namespace App\Models;

use App\Enums\FreightStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Freight extends Model
{

    protected $casts = [
        'status' => FreightStatus::class
    ];

    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }
}
