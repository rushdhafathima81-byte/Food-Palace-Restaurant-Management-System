<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutPage;

class AboutController extends Controller
{
   public function about()
{
    $aboutitems = Aboutpage::all();

    return view('main.about', compact('aboutitems'));
}
}
