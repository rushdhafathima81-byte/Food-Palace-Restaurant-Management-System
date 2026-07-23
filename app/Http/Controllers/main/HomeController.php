<?php

namespace App\Http\Controllers\main;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\HeroSection;
use App\Models\Services;
use App\Models\Testimonial;

class HomeController extends Controller
{
   public function index()

    // $herosections = HeroSection::all();

    // return view('main.home', compact('herosections'));

    {
        
    $herossections = HeroSection::where('status',1)->get();

    $servicesections = Services::where('status',1)->get();

    $testimonial = Testimonial::where('status',1)->get();
     
    return view('main.home', compact('herossections','servicesections','testimonial'));
   }


}

