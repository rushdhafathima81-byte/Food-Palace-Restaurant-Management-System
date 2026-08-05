<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\File;

class MenuItemController extends Controller
{

    public function list()
    {
        $menuitem = MenuItem::with('category')->get();

        return view('dashboard.menuitem.list', compact('menuitem'));
    }

    // public function list()
    // {
    //     $menuitem = MenuItem::with('category')->get();

    //     foreach($menuitem as $item){
    //         echo $item->category;
    //     }

    //     exit;
    // }

    // Show MenuItem create form
    public function create()
    {
        $categories = Category::where('status', 1)->get();

        return view('dashboard.menuitem.create', compact('categories'));
    }


    // Store MenuItem
    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'is_featured' => 'nullable|boolean',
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


        MenuItem::create([

            'name'=>$request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,

            'image'=>$imageName,

            'description'=>$request->description,
            'is_featured' => $request->has('is_featured'),
            
            'status'=>$request->status

        ]);


        return redirect()
                ->route('menuitem.list')
                ->with('success','MenuItem created successfully');

    }
    public function edit($id)
    {
        $menuitem = MenuItem::findOrFail($id);
        $categories = Category::all();

        return view('dashboard.menuitem.edit', compact('menuitem','categories'));
    }

    public function update(Request $request, $id)
    {
        $menuitem = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',

            'status' => 'required'
        ]);


        // New image upload
        if ($request->hasFile('image')) {

            // Delete old image
            if ($menuitem->image && File::exists(public_path('dumy/' . $menuitem->image))) {

                File::delete(public_path('dumy/' . $menuitem->image));
            }


            // Upload new image
            $imageName = time().'.'.$request->image->extension();

            $request->image->move(
                public_path('dumy/'),
                $imageName
            );


            $menuitem->image = $imageName;
        }


        // Update fields
        $menuitem->name = $request->name;
        $menuitem->price = $request->price;
        $menuitem->category_id = $request->category_id;
        $menuitem->description = $request->description;
        $menuitem->status = $request->status;
        $menuitem->is_featured = $request->has('is_featured');        
        $menuitem->save();


        return redirect()
                ->route('menuitem.list')
                ->with('success','MenuItem updated successfully.');
    }

        public function destroy($id)
    {
        $menuItem = menuItem::findOrFail($id);

        // Delete image
        if ($menuItem->image && File::exists(public_path('dumy/' . $menuItem->image))) {
            File::delete(public_path('dumy/' . $menuItem->image));
        }

        // Delete record
        $menuItem->delete();

        return redirect()
                ->route('menuitem.list')
                ->with('success', 'MenuItem deleted successfully.');
    }
    
    public function toggleFeatured($id)
    {
        $menuItem = MenuItem::findOrFail($id);

        $menuItem->is_featured = !$menuItem->is_featured;

        $menuItem->save();

        return response()->json([
            'success' => true
        ]);
    }

}