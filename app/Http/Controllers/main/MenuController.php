<?php

namespace App\Http\Controllers\main;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\SpecialOffer;
use App\Models\ComboMeal;
use App\Models\Menuhero;


class MenuController extends Controller
{
    public function menu()
    {
        $categories = Category::where('status', 'active')
                        ->orderBy('name')
                        ->get();

        $menuItems = MenuItem::with('category')
                        ->where('status', 1)
                        ->get();

        $specialOffers = SpecialOffer::with([
                'categories',
                'menuItems'
            ])
            ->where('status', 'active')
            ->get();

        $comboMeals = ComboMeal::with('menuItems')
                        ->where('status', 'active')
                        ->get();

        $menuheros = Menuhero::where('status', 1)->latest()->first();
                

        return view('main.menu', compact(
            'categories',
            'menuItems',
            'specialOffers',
            'comboMeals',
            'menuheros'
        ));
    }
}
