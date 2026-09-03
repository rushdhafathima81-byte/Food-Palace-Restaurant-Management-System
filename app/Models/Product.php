<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Product extends Model
{

protected $fillable=[
    'category_id',
    'name',
    'description',
    'price',
    'image',
    'status'
];


public function category()
{
    return $this->belongsTo(Category::class);
}


public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}


public function reviews()
{
    return $this->hasMany(Review::class);
}

}