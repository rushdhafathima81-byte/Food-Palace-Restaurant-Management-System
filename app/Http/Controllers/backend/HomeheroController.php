<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeheroController extends Controller
{
   public function homehero()
    {
        
        return view ('dashboard.homehero.create');
    }  

    public function homehero_list()
    {
        
        return view ('dashboard.homehero.list');
    }  
}
