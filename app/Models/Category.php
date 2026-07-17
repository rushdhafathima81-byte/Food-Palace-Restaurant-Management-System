<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    //
    use HasFactory;

    protected $fillable = ['name','description','image_url','status'];
    public function foodItems()
    {
        return $this->hasMany(FoodItem::class);
    }
=======

class Category extends Model
{
    protected $fillable = [
        'name',
        'image',
        'status'
    ];


    public function products()
    {
        return $this->hasMany(Product::class);
    }

>>>>>>> develop
}
