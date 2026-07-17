<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menupage extends Model
{
  protected $fillable = [
        'title',
        'description',
        'menu_image',
        'category_name',
        'price',
        'category',
        'status',
    ];


    protected $casts = [
        'status' => 'boolean',
        'price' => 'decimal:2',
    ];
}
