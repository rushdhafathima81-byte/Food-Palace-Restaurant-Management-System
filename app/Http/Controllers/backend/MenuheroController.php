<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuheroController extends Controller
{
//    public function menuhero()
//     {
        
//         return view ('dashboard.menuhero.create');
//     }  

//     public function menuhero_list()
//     {
        
//         return view ('dashboard.menuhero.list');
//     }  

    

    // Show all Hero Sections
    public function menuhero_list()
    {
        $herosections = HeroSection::all();

        return view('dashboard.menuhero.list', compact('herosections'));
    }

    // Show create form
    public function menuhero_create()
    {
        return view('dashboard.menuhero.create');
    }

    
    public function menuhero_store(Request $request)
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
        ->route('menuhero.list')
        ->with('success','Hero Section created successfully');
}



 public function edit($id)
    {
        $herosections = HeroSection::findOrFail($id);

        return view('dashboard.menuhero.edit', compact('herosections'));
    }

    public function update(Request $request, $id)
    {
        $herosections = HeroSection::findOrFail($id);

        $request->validate([
            'sub_title' => 'required|string|max:255',
            'title_line_1' => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required'
        ]);

        // Check if a new image is uploaded
        if ($request->hasFile('image')) {

            // Delete old image
            if ($herosections->image && File::exists(public_path('images/' . $herosections->image))) {
                File::delete(public_path('images/' . $herosections->image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/'),
                $imageName
            );

            $herosections->image = $imageName;
        }

        // Update other fields
        $herosections->sub_title = $request->sub_title;
        $herosections->title_line_1 = $request->title_line_1;
        $herosections->description = $request->description;
        $herosections->button_text = $request->button_text;
        $herosections->button_link = $request->button_link;
        $herosections->status = $request->status;

        $herosections->save();

        return redirect()
                ->route('menuhero.list')
                ->with('success', 'Herosections updated successfully.');
    }

        public function destroy($id)
    {
        $herosections = HeroSection::findOrFail($id);

        // Delete image
        if ($herosections->image && File::exists(public_path('images/' . $herosections->image))) {
            File::delete(public_path('images/' . $herosections->image));
        }

        // Delete record
        $herosections->delete();

        return redirect()
                ->route('menuhero.list')
                ->with('success', 'Menuhero deleted successfully.');
    }
    

}
