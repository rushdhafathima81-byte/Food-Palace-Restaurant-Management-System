<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantTable extends Model
{
    protected $fillable = [
        'table_number',
        'capacity',
        'status',
    ];

    public function diningSessions(): HasMany
    {
        return $this->hasMany(DiningSession::class);
    }
}