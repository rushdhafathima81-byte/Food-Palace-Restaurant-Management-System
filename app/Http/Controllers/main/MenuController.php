<?php

namespace App\Http\Controllers\main;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;

class MenuController extends Controller
{
    //C:\Users\moham\Desktop\Alpha\restaurant\app\Http\Controllers\MenuController.php
    public function menu(){
        return view('main.menu');
    }
}
