<?php

namespace App\Models;
use App\Models\MenuItem;

use Illuminate\Database\Eloquent\Model;

class ComboMeal extends Model
{

    protected $fillable = [

        'name',
        'image',
        'description',
        'price',
        'start_date',
        'end_date',
        'status'

    ];


    public function menuItems()
    {
        return $this->belongsToMany(
            MenuItem::class,
            'combo_meal_menu_item'
        );
    }

}