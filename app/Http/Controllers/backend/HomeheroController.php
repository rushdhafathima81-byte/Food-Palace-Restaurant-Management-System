<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;

class HomeheroController extends Controller
{
//    public function homehero()
//     {
        
//         return view ('dashboard.homehero.create');
//     }  

//     public function homehero_list()
//     {
        
//         return view ('dashboard.homehero.list');
//     }  

    

    // Show all Hero Sections
    public function homehero_list()
    {
        $herosections = HeroSection::all();

        return view('dashboard.homehero.list', compact('herosections'));
    }

    // Show create form
    public function homehero_create()
    {
        return view('dashboard.homehero.create');
    }

    
    public function homehero_store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'sub_title' => 'required|string|max:255',
        'title_line_1' => 'required|string|max:255',
        'description' => 'required|string',
        'button_text' => 'nullable|string|max:255',
        'button_link' => 'nullable|string|max:255',
        'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status' => 'required',
    ]);

$imageName = null;

if ($request->hasFile('hero_image')) {

    $imageName = time().'.'.$request->hero_image->extension();

    $request->hero_image->move(
        public_path('images'),
        $imageName
    );
}

HeroSection::create([

    'sub_title' => $request->sub_title,

    'title_line_1' => $request->title_line_1,

    'description' => $request->description,

    'button_text' => $request->button_text,

    'button_link' => $request->button_link,
    

    'hero_image' => $imageName,

    'status' => $request->status,

]);

    // HeroSection::create([

    //     'sub_title' => $request->sub_title,

    //     'title_line_1' => $request->title_line_1,

    //     'description' => $request->description,

    //     'button_text' => $request->button_text,

    //     'button_link' => $request->button_link,

    //     'hero_image' => $imageName,

    //     'status' => $request->status,

    // ]);


    return redirect()
        ->route('homehero.list')
        ->with('success','Hero Section created successfully');
}

}
