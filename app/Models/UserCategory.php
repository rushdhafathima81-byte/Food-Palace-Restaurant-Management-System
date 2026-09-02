<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UserCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public static function makeSlug(string $name): string
    {
        return Str::slug($name, '_');
    }
}