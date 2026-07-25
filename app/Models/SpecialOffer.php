<?php

namespace App\Models;

use App\Models\Category;
use App\Models\MenuItem;

use Illuminate\Database\Eloquent\Model;

class SpecialOffer extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'status',
    ];


    public function menuItems()
    {
        return $this->belongsToMany(
            MenuItem::class,
            'special_offer_menu_item'
        );
    }

    public function categories()
    {
        return $this->belongsToMany(
            Category::class,
            'special_offer_category'
        );
    }
}