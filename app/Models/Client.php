<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    public function sent(): HasMany
    {
        return $this->hasMany(Freight::class, 'sender_id');
    }

    public function received(): HasMany
    {
        return $this->hasMany(Freight::class, 'recipient_id');
    }
}
