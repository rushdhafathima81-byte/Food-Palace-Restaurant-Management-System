<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\File;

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
                public_path('dumy/'),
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
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('dashboard.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required'
        ]);

        // Check if a new image is uploaded
        if ($request->hasFile('image')) {

            // Delete old image
            if ($category->image && File::exists(public_path('dumy/' . $category->image))) {
                File::delete(public_path('dumy/' . $category->image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('dumy/'),
                $imageName
            );

            $category->image = $imageName;
        }

        // Update other fields
        $category->name = $request->name;
        $category->description = $request->description;
        $category->status = $request->status;

        $category->save();

        return redirect()
                ->route('categories.list')
                ->with('success', 'Category updated successfully.');
    }

        public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Delete image
        if ($category->image && File::exists(public_path('dumy/' . $category->image))) {
            File::delete(public_path('dumy/' . $category->image));
        }

        // Delete record
        $category->delete();

        return redirect()
                ->route('categories.list')
                ->with('success', 'Category deleted successfully.');
    }
    

}