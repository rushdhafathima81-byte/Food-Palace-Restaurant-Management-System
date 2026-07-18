<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menupage extends Model
{
  protected $fillable = [
        'title',
        'des',
        'menu_image',
        'category_name',
        'name',
        'price',
        'description',
        'status',
    ];


    protected $casts = [
        'status' => 'boolean',
        'price' => 'decimal:2',
    ];
}
