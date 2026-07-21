<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer;
use App\Models\Category;
use App\Models\MenuItem;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\File;

class SpecialOfferController extends Controller
{
    // public function list()
    // {
    //     $specialoffers = SpecialOffer::latest()->get();

    //     return view('dashboard.specialoffers.list', compact('specialoffers'));
    // }
    public function list()
    {
        $specialoffers = SpecialOffer::with([
            'categories','menuItems'])->get();

        return view('dashboard.specialoffers.list',compact('specialoffers')
        );
    }

    public function create()
    {
        $categories = Category::all();
        $menuitems = MenuItem::all();

        return view('dashboard.specialoffers.create', compact('categories', 'menuitems'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' => 'nullable|string',

            'discount_type' => 'required|in:percentage,fixed_amount',

            'discount_value' => 'required|numeric|min:0',

            'start_date' => 'required|date',

            'end_date' => 'required|date|after_or_equal:start_date',

            'status' => 'required',

            'categories' => 'nullable|array',

            'menu_items' => 'nullable|array',

        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('dumy/'),
                $imageName
            );
        }

        $specialoffers = SpecialOffer::create([

            'title' => $request->title,

            'image' => $imageName,

            'description' => $request->description,

            'discount_type' => $request->discount_type,

            'discount_value' => $request->discount_value,

            'start_date' => $request->start_date,

            'end_date' => $request->end_date,

            'status' => $request->status,

        ]);

        // Attach Categories
        if ($request->filled('categories')) {
            $specialoffers->categories()->sync($request->categories);
        }

        // Attach Menu Items
        if ($request->filled('menu_items')) {
            $specialoffers->menuItems()->sync($request->menu_items);
        }

        return redirect()
            ->route('specialoffers.list')
            ->with('success', 'Special Offer created successfully.');
    }

    public function edit($id)
    {
        $specialoffers = SpecialOffer::with([
            'categories',
            'menuItems'
        ])->findOrFail($id);


        $categories = Category::all();

        $menuitems = MenuItem::all();


        return view(
            'dashboard.specialoffers.edit',
            compact(
                'specialoffers',
                'categories',
                'menuitems'
            )
        );
    }
    
    public function update(Request $request, $id)
    {
        $specialoffers = SpecialOffer::findOrFail($id);


        $request->validate([

            'title' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'description' => 'nullable|string',

            'discount_type' => 'required|in:percentage,fixed_amount',

            'discount_value' => 'required|numeric|min:0',

            'start_date' => 'required|date',

            'end_date' => 'required|date|after_or_equal:start_date',

            'status' => 'required',

        ]);



        // Image Upload

        if($request->hasFile('image'))
        {

            // Delete old image

            if(
                $specialoffers->image &&
                File::exists(public_path('dumy/'.$specialoffers->image))
            )
            {
                File::delete(
                    public_path('dumy/'.$specialoffers->image)
                );
            }


            $imageName = time().'.'.$request->image->extension();


            $request->image->move(
                public_path('dumy/'),
                $imageName
            );


            $specialoffers->image = $imageName;

        }



        // Update data

        $specialoffers->title = $request->title;

        $specialoffers->description = $request->description;

        $specialoffers->discount_type = $request->discount_type;

        $specialoffers->discount_value = $request->discount_value;

        $specialoffers->start_date = $request->start_date;

        $specialoffers->end_date = $request->end_date;

        $specialoffers->status = $request->status;


        $specialoffers->save();



        // Update relations

        $specialoffers->categories()
            ->sync($request->categories ?? []);


        $specialoffers->menuItems()
            ->sync($request->menu_items ?? []);




        return redirect()
            ->route('specialoffers.list')
            ->with(
                'success',
                'Special Offer updated successfully.'
            );
    }

    public function destroy($id)
    {
        $specialoffers = SpecialOffer::findOrFail($id);


        // Delete image
        if (
            $specialoffers->image &&
            File::exists(public_path('dumy/'.$specialoffers->image))
        ) {

            File::delete(
                public_path('dumy/'.$specialoffers->image)
            );

        }


        // Remove category relations
        $specialoffers->categories()->detach();


        // Remove menu item relations
        $specialoffers->menuItems()->detach();


        // Delete specialoffers
        $specialoffers->delete();


        return redirect()
            ->route('specialoffers.list')
            ->with(
                'success',
                'Special Offer deleted successfully.'
            );
    }


}
