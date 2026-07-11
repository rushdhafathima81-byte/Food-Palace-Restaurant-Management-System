<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    //C:\Users\moham\Desktop\Alpha\restaurant\app\Http\Controllers\MenuController.php
    public function menu(){
        return view('main.layouts.menu');
    }
}
