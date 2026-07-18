<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function list()
    {
        $categories = Category::all();

        return view('dashboard.categories.list', compact('categories'));
    }
    
    // Show category create form
    public function create()
    {
        return view('dashboard.categories.create');
    }


    // Store category
    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' => 'nullable|string',

            'status' => 'required'

        ]);


        $imageName = null;


        if($request->hasFile('image'))
        {
            $imageName = time().'.'.$request->image->extension();

            $request->image->move(
                public_path('dumy'),
                $imageName
            );
        }


        Category::create([

            'name'=>$request->name,

            'image'=>$imageName,

            'description'=>$request->description,

            'status'=>$request->status

        ]);


        return redirect()
                ->route('categories.list')
                ->with('success','Category created successfully');

    }

}