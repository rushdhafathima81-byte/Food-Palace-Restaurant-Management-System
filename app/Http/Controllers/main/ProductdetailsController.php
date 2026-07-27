<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menupage;

class ProductdetailsController extends Controller
{
   public function productdetails()
{
    

    return view('main.productdetails');
}
}
