<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MenuItem;
use App\Models\SpecialOffer;



class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'status'
    ];

    //one to many
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    //many to many
    public function specialOffers()
    {
        return $this->belongsToMany(
            SpecialOffer::class,
            'special_offer_category'
        );
    }

    //no need
    public function foodItems()
    {
        return $this->hasMany(FoodItem::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}