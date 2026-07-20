<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\Request;

class AboutlController extends Controller
{
    public function about_list()
    {
        $aboutitems = AboutPage::all();

        return view('dashboard.about.list', compact('aboutitems'));
    }

    // Show create form
    public function about_create()
    {
        return view('dashboard.about.create');
    }

    
    public function about_store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'name1' => 'required|string|max:255',
        'name2' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'description' => 'required|string',
        
        'status' => 'required',
    ]);

$imageName = null;

if ($request->hasFile('image')) {

    $imageName = time().'.'.$request->image->extension();

    $request->image->move(
        public_path('images'),
        $imageName
    );
}

AboutPage::create([

    'name1' => $request->name1,

    'name2' => $request->name2,

     'image' => $imageName,

    'description' => $request->description,

    

   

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
        ->route('about.list')
        ->with('success','About Page created successfully');
}
}
