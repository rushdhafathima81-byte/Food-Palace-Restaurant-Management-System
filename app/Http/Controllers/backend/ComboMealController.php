<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ComboMeal;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class ComboMealController extends Controller
{

    // List
    public function list()
    {
        $combomeals = ComboMeal::with('menuItems')->get();

        return view('dashboard.combomeals.list',compact('combomeals')
        );
    }



    // Create Page
    public function create()
    {
        $menuitems = MenuItem::where('status',1)->get();


        return view('dashboard.combomeals.create',compact('menuitems')
        );
    }



    // Store
    public function store(Request $request)
    {

        $request->validate([

            'name'=>'required|string|max:255',

            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description'=>'nullable|string',

            'price'=>'required|numeric',

            'start_date'=>'nullable|date',

            'end_date'=>'nullable|date',

            'status'=>'required',

            'menu_items'=>'required|array'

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



        $combo = ComboMeal::create([

            'name'=>$request->name,

            'image'=>$imageName,

            'description'=>$request->description,

            'price'=>$request->price,

            'start_date'=>$request->start_date,

            'end_date'=>$request->end_date,

            'status'=>$request->status

        ]);



        // attach menu items

        $combo->menuItems()
              ->attach($request->menu_items);



        return redirect()
            ->route('combomeals.list')
            ->with(
                'success',
                'Combo Meal created successfully'
            );

    }

    public function edit($id)
    {
        $combomeal = ComboMeal::with('menuItems')
                        ->findOrFail($id);

        $menuitems = MenuItem::where('status', 1)->get();

        return view(
            'dashboard.combomeals.edit',
            compact(
                'combomeal',
                'menuitems'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $combomeal = ComboMeal::findOrFail($id);

        $request->validate([

            'name' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' => 'nullable|string',

            'price' => 'required|numeric',

            'start_date' => 'nullable|date',

            'end_date' => 'nullable|date',

            'status' => 'required',

            'menu_items' => 'required|array'

        ]);


        if ($request->hasFile('image')) {

            if (
                $combomeal->image &&
                File::exists(public_path('dumy/'.$combomeal->image))
            ) {

                File::delete(
                    public_path('dumy/'.$combomeal->image)
                );

            }

            $imageName = time().'.'.$request->image->extension();

            $request->image->move(
                public_path('dumy/'),
                $imageName
            );

            $combomeal->image = $imageName;
        }


        $combomeal->name = $request->name;

        $combomeal->description = $request->description;

        $combomeal->price = $request->price;

        $combomeal->start_date = $request->start_date;

        $combomeal->end_date = $request->end_date;

        $combomeal->status = $request->status;

        $combomeal->save();


        // Update Pivot Table

        $combomeal->menuItems()->sync(
            $request->menu_items
        );


        return redirect()
            ->route('combomeals.list')
            ->with(
                'success',
                'Combo Meal updated successfully.'
            );
    }

    public function destroy($id)
    {
        $combomeal = ComboMeal::findOrFail($id);

        // Delete image
        if (
            $combomeal->image &&
            File::exists(public_path('dumy/' . $combomeal->image))
        ) {
            File::delete(public_path('dumy/' . $combomeal->image));
        }

        // Remove all menu item relationships
        $combomeal->menuItems()->detach();

        // Delete combo meal
        $combomeal->delete();

        return redirect()
                ->route('combomeals.list')
                ->with('success', 'Combo Meal deleted successfully.');
    }

}