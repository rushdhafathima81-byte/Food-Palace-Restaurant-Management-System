<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Services;

class ServiceController extends Controller
{
   public function services()
{
    $servicesections = Services::all();

    return view('main.services', compact('servicesections'));
}
}
