<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\SpecialOffer;


class MenuItem extends Model
{
    protected $fillable = [
        'name',
        'price',
        'image',
        'description',
        'category_id',
        'is_featured',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function specialOffers()
    {
        return $this->belongsToMany(
            SpecialOffer::class,
            'special_offer_menu_item'
        );
    }

    public function comboMeals()
    {
        return $this->belongsToMany(
            ComboMeal::class,
            'combo_meal_menu_item'
        );
    }
}